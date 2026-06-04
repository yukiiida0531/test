<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use App\Mail\Project\CompanyCreated;
use App\Mail\Project\CompanyUpdated;
use App\Mail\Project\CompanyDeleted;
use App\Company;
use App\Client;
use App\Supplier;
use App\User;
use App\approval;
use App\approvalCompany;

class CompanyService
{
  /**
   * 取引先検索
   * @param  [type]  $params   [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function searchCompanies($params, $pageSize=0) {
    $model = Company::orderBy('id', 'asc');
    if (isset($params['company_id'])) {
      $companyId = ltrim($params['company_id'], "0");
      $model = $model->where('id', 'like', "%{$companyId}%");
    }
    if (!empty($params['company_name'])) {
      $model = $model->where(function($q) use($params) {
        $q->where('name', 'like', "%{$params['company_name']}%")
          ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
      });
    }
    if (!empty($params['kana'])) $model = $model->where('kana', 'like', "%{$params['kana']}%");
    if (!empty($params['company_note'])) $model = $model->where('note', 'like', "%{$params['company_note']}%");
    if (!empty($params['corporate_number'])) $model = $model->where('corporate_number', 'like', "%{$params['corporate_number']}%");
    if (!empty($params['user_id'])) $model=$model->where('user_id', $params['user_id']);
    $model = $model->with(['client', 'supplier']);
    $companies = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $companies;
  }

  public function getEmptyCompany() {
    return new Company;
  }

  public function getCompany($companyId) {
    return Company::with(['client', 'supplier'])
      ->find($companyId);
  }

  public function addCompany($user, $data) {
    $company = new Company;
    $company = $this->storeCompany($company,$user, $data);

    if (isset($data['client']) && $data['client'] == 'on') {
      $this->addClient($company->id, $data);
    }

    if (isset($data['supplier']) && $data['supplier'] == 'on') {
      $this->addSupplier($company->id, $data);
    }

    return $company;
  }

  public function updateCompany($companyId, $user, $data) {
    $company = $this->getCompany($companyId);

    if (isset($data['client']) && $data['client'] == 'on') {
      $this->updateClient($company, $data);
    } else {
      $result = $this->deleteClient($company);
      if($result) $company->updated_at = now();
    }

    if (isset($data['supplier']) && $data['supplier'] == 'on') {
      $this->updateSupplier($company, $data);
    } else {
      $result = $this->deleteSupplier($company);
      if($result) $company->updated_at = now();
    }
    $company = $this->storeCompany($company, $user, $data);
    return $company;
  }

  public function deleteCompany($companyId) {
    $company = $this->getCompany($companyId);
    $company->delete();
    $this->deleteClient($company);
    $this->deleteSupplier($company);
    return $company;
  }

  public function addCompanyByApproval($approval,$approvalCompany) {

    $company = new Company;
    $company = $this->storeCompanyByApproval($company, $approval, $approvalCompany);
    
    if ($approvalCompany->client_flag=='1') {
      $this->addClientByApproval($company->id, $approvalCompany);
    }

    if ($approvalCompany->supplier_flag=='1') {
      $this->addSupplierByApproval($company->id, $approvalCompany);
    }

    return $company;
  }
  /**
   * 受注先検索
   * @param  [type]  $params   [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function searchClients($params, $pageSize=0) {
    $model = Client::orderBy('id', 'asc');
    if (isset($params['company_id'])) {
      $companyId = ltrim($params['company_id'], "0");
      $model = $model->whereHas('Company', function($q) use($companyId){
        $q->where('id', 'like', "%{$companyId}%");
      });
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('Company', function($q) use($params){
        $q->where('name', 'like', "%{$params['company_name']}%")
          ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
      });
    }
    $model = $model->with('Company');
    $clients = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $clients;
  }

  /**
   * 発注先検索
   * @param  [type]  $params   [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function searchSuppliers($params, $pageSize=0) {
    $model = Supplier::orderBy('id', 'asc');
    if (isset($params['company_id'])) {
      $companyId = ltrim($params['company_id'], "0");
      $model = $model->whereHas('Company', function($q) use($companyId){
        $q->where('id', 'like', "%{$companyId}%");
      });
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('Company', function($q) use($params){
        $q->where('name', 'like', "%{$params['company_name']}%")
          ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
      });
    }

    $model = $model->with('Company');
    $suppliers = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $suppliers;
  }

  public function sendCompanyCreatedMail(Company $company, User $user) {
    $to = config('common.system_mail_address');
    array_push($to, $user->email);
    Mail::to($to)->send(new CompanyCreated($company, $user));
  }

  public function sendCompanyUpdatedMail(Company $after, Company $before, User $user) {
    $to = config('common.system_mail_address');
    array_push($to, $user->email);
    Mail::to($to)->send(new CompanyUpdated($after, $before, $user));
  }

  public function sendCompanyDeletedMail(Company $company, User $user) {
    $to = config('common.system_mail_address');
    array_push($to, $user->email);
    Mail::to($to)->send(new CompanyDeleted($company, $user));
  }

  private function addClient($companyId, $data) {
    $client = new Client;
    $client->company_id = $companyId;
    $this->storeClient($client, $data);
  }

  private function updateClient($company, $data) {
    $client = $company->client;
    if (!$client->exists) {
      $client = new Client;
      $client->company_id = $company->id;
    }
    $this->storeClient($client, $data);
  }

  private function deleteClient($company) {
    if ($company->client->exists) {
      return $company->client->delete();
    }
    return false;
  }

  private function addSupplier($companyId, $data) {
    $supplier = new Supplier;
    $supplier->company_id = $companyId;
    $this->storeSupplier($supplier, $data);
  }

  private function updateSupplier($company, $data) {
    $supplier = $company->supplier;
    if (!$supplier->exists) {
      $supplier = new Supplier;
      $supplier->company_id = $company->id;
    }
    $this->storeSupplier($supplier, $data);
  }

  private function deleteSupplier($company) {
    if ($company->supplier->exists) {
      return $company->supplier->delete();
    } else {
      return false;
    }
  }

  private function addClientByApproval($companyId, $data) {
    $client = new Client;
    $client->company_id = $companyId;
    $this->storeClientByApproval($client, $data);
  }
  
  private function addSupplierByApproval($companyId, $data) {
    $supplier = new Supplier;
    $supplier->company_id = $companyId;
    $this->storeSupplierByApproval($supplier, $data);
  }

  private function storeCompany(Company $company, $user, $data) {
    // 基本情報
    $company->name = $data['company_name'];
    $company->kana = $data['kana'];
    $company->abbreviation = $data['abbreviation'];
    $company->corporate_number = $data['corporate_number'];
    $company->solo_proprietorship = $data['solo_proprietorship'];
    $company->qualified_invoice = isset($data['qualified_invoice']) ? $data['qualified_invoice'] : null;
    $company->registration_number = $data['registration_number'];
    // 取引事業所
    $company->zip_code = $data['zip_code'];
    $company->prefecture = $data['prefecture'];
    $company->city = $data['city'];
    $company->address = $data['address'];
    $company->tel = $data['tel'];
    $company->fax = $data['fax'];

    // 本社所在地
    if (isset($data['same_as'])&&$data['same_as']==1) {
      $company->head_office_zip_code = $data['zip_code'];
      $company->head_office_prefecture = $data['prefecture'];
      $company->head_office_city = $data['city'];
      $company->head_office_address = $data['address'];
      $company->head_office_tel = $data['tel'];
      $company->head_office_fax = $data['fax'];
    } else {
      $company->head_office_zip_code = $data['head_office_zip_code'];
      $company->head_office_prefecture = $data['head_office_prefecture'];
      $company->head_office_city = $data['head_office_city'];
      $company->head_Office_address = $data['head_office_address'];
      $company->head_office_tel = $data['head_office_tel'];
      $company->head_office_fax = $data['head_office_fax'];
    }
    
    $company->company_url = $data['company_url'];
    $company->same_as = $data['same_as'];
    $company->user_id = $data['company_pic'];
    $company->request_number = $data['request_number'];
    $company->note = $data['note'];
    // 代表者
    $company->representative_position = $data['representative_position'];
    $company->representative_name = $data['representative_name'];
    $company->representative_email = $data['representative_email'];
    // 営業担当者
    $company->sales_dept = $data['sales_dept'];
    $company->sales_position = $data['sales_position'];
    $company->sales_pic = $data['sales_pic'];
    $company->sales_email = $data['sales_email'];
    // 会社概要
    $company->est_year = $data['est_year'];
    $company->est_month = $data['est_month'];
    $company->est_day = $data['est_day'];
    $company->capital = $data['capital'];
    $company->industry = $data['industry'];
    $company->number_of_employees = $data['number_of_employees'];
    $company->closing_month = $data['closing_month'];
    $company->business_item1 = $data['business_item1'];
    $company->business_item2 = $data['business_item2'];
    $company->business_item3 = $data['business_item3'];
    $company->business_item4 = $data['business_item4'];
    $company->business_item5 = $data['business_item5'];

    $company->purpose = isset($data['purpose']) ? $data['purpose'] : null;
    $company->expected_first_order = isset($data['expected_first_order']) ? $data['expected_first_order'] : null ;
    $company->special_notes = isset($data['special_notes']) ? $data['special_notes'] : null ;
    // 与信
    if ($company->credit_rank != $data['credit_rank'] || $company->credit_sign != $data['credit_sign']) {
      $company->credit_update_user_id = $user->id;
      $company->credit_updated_at = now();
    }
    $company->credit_rank = $data['credit_rank'];
    $company->credit_sign = $data['credit_sign'];

    $company->save();
    return $company;
  }

  private function storeCompanyByApproval(Company $company, $approval, $approvalCompany) {
    // 基本情報
    $company->name = $approvalCompany->company_name;
    $company->kana = $approvalCompany->company_kana;
    $company->abbreviation = $approvalCompany->company_abbreviation;
    $company->corporate_number = $approvalCompany->corporate_number;
    $company->solo_proprietorship = $approvalCompany->solo_proprietorship;
    $company->qualified_invoice = $approvalCompany->qualified_invoice;
    $company->registration_number = $approvalCompany->registration_number;
    // 取引事業所
    $company->zip_code = $approvalCompany->trading_office_zip_code;
    $company->prefecture = $approvalCompany->trading_office_prefecture;
    $company->city = $approvalCompany->trading_office_city;
    $company->address = $approvalCompany->trading_office_address;
    $company->tel = $approvalCompany->trading_office_tel;
    $company->fax = $approvalCompany->trading_office_fax;

    // 本社所在地
    if ($approvalCompany->same_as==1) {
      $company->head_office_zip_code = $approvalCompany->trading_office_zip_code;
      $company->head_office_prefecture = $approvalCompany->trading_office_prefecture;
      $company->head_office_city = $approvalCompany->trading_office_city;
      $company->head_office_address = $approvalCompany->trading_office_address;
      $company->head_office_tel = $approvalCompany->trading_office_tel;
      $company->head_office_fax = $approvalCompany->trading_office_fax;  
    } else {
      $company->head_office_zip_code = $approvalCompany->head_office_zip_code;
      $company->head_office_prefecture = $approvalCompany->head_office_prefecture;
      $company->head_office_city = $approvalCompany->head_office_city;
      $company->head_office_address = $approvalCompany->head_office_address;
      $company->head_office_tel = $approvalCompany->head_office_tel;
      $company->head_office_fax = $approvalCompany->head_office_fax;
    }
    $company->same_as = $approvalCompany->same_as;
    $company->company_url = $approvalCompany->company_url;
    // 代表者    
    $company->representative_position = $approvalCompany->representative_position;
    $company->representative_name = $approvalCompany->representative_name;
    $company->representative_email = $approvalCompany->representative_email;
    // 営業担当者    
    $company->sales_dept = $approvalCompany->sales_dept;
    $company->sales_position = $approvalCompany->sales_position;
    $company->sales_pic = $approvalCompany->sales_pic;
    $company->sales_email = $approvalCompany->sales_email;
    // 会社概要
    $company->est_year = $approvalCompany->est_year;
    $company->est_month = $approvalCompany->est_month;
    $company->est_day = $approvalCompany->est_day;
    $company->capital = $approvalCompany->capital;
    $company->industry = $approvalCompany->industry;
    $company->number_of_employees = $approvalCompany->number_of_employees;
    $company->closing_month = $approvalCompany->closing_month;
    $company->business_item1 = $approvalCompany->business_item1;
    $company->business_item2 = $approvalCompany->business_item2;
    $company->business_item3 = $approvalCompany->business_item3;
    $company->business_item4 = $approvalCompany->business_item4;
    $company->business_item5 = $approvalCompany->business_item5;
    // 与信情報
    $company->credit_rank = $approvalCompany->credit_rank;
    $company->credit_sign = $approvalCompany->credit_sign;
    $company->credit_update_user_id = $approvalCompany->credit_update_user_id;
    $company->credit_updated_at = $approvalCompany->credit_updated_at;

    $company->purpose = $approvalCompany->purpose;
    $company->expected_first_order = $approvalCompany->expected_first_order;
    $company->special_notes = $approvalCompany->special_notes;
    $company->note = $approvalCompany->special_notes;

    $company->user_id = $approval->voter_id;
    $company->approval_id = $approval->id;
    $company->request_number = $approval->approval_number;

    $company->save();
    return $company;
  }

  private function storeClient(Client $client, $data) {
    $client->dept = $data['c_dept'];
    $client->position = $data['c_position'];
    $client->pic = $data['c_pic'];
    $client->email = $data['c_email'];
    $client->transfer_to = implode(",", $data['c_transfer_to']);
    $client->delivery_method = isset($data['c_delivery_method']) ? implode(",", $data['c_delivery_method']) : null;
    $client->cut_off_day = $data['c_cut_off_day'];
    $client->payment_term = $data['c_payment_term'];
    $client->payment_day = $data['c_payment_day'];
    $client->payment_type = $data['c_payment_type'];
    $client->save();
    return $client;
  }

  private function storeSupplier(Supplier $supplier, $data) {
    $supplier->dept = $data['s_dept'];
    $supplier->position = $data['s_position'];
    $supplier->pic = $data['s_pic'];
    $supplier->email = $data['s_email'];
    $supplier->bank = $data['s_bank'];
    $supplier->branch = $data['s_branch'];
    $supplier->account_type = $data['s_account_type'];
    $supplier->account_number = $data['s_account_number'];
    $supplier->account_holder = $data['s_account_holder'];
    $supplier->cut_off_day = $data['s_cut_off_day'];
    $supplier->payment_term = $data['s_payment_term'];
    $supplier->payment_day = $data['s_payment_day'];
    $supplier->delivery_method = isset($data['s_delivery_method']) ? implode(",", $data['s_delivery_method']) : null;
    $supplier->my_number_received = $data['my_number_received'];
    $supplier->save();
    return $supplier;
  }

  private function storeClientByApproval(Client $client, $approvalCompany) {
    $client->dept = $approvalCompany->client_dept;
    $client->position = $approvalCompany->client_position;
    $client->pic = $approvalCompany->client_pic;
    $client->email = $approvalCompany->client_email;
    $client->transfer_to = $approvalCompany->transfer_to;
    $client->cut_off_day = $approvalCompany->client_cut_off_day;
    $client->payment_term = $approvalCompany->client_payment_term;
    $client->payment_day = $approvalCompany->client_payment_day;
    $client->payment_type = $approvalCompany->client_payment_type;
    $client->delivery_method = $approvalCompany->client_delivery_method;
    $client->save();
    return $client;
  }

  private function storeSupplierByApproval(Supplier $supplier, $approvalCompany) {
    $supplier->dept = $approvalCompany->supplier_dept;
    $supplier->position = $approvalCompany->supplier_position;
    $supplier->pic = $approvalCompany->supplier_pic;
    $supplier->email = $approvalCompany->supplier_email;
    $supplier->bank = $approvalCompany->bank;
    $supplier->branch = $approvalCompany->branch;
    $supplier->account_type = $approvalCompany->account_type;
    $supplier->account_number = $approvalCompany->account_number;
    $supplier->account_holder = $approvalCompany->account_holder;
    $supplier->cut_off_day = $approvalCompany->supplier_cut_off_day;
    $supplier->payment_term = $approvalCompany->supplier_payment_term;
    $supplier->payment_day = $approvalCompany->supplier_payment_day;
    $supplier->delivery_method = $approvalCompany->supplier_delivery_method;
    $supplier->my_number_received = $approvalCompany->my_number_received;
    $supplier->save();
    return $supplier;
  }
  /**
   * 取引先一覧表
   *
   * @param array $param
   */
  public function exportCompanyList($companies) {
    

    // テンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/companylist.xlsx'));
    $sheet = $spreadsheet->getSheetByName("取引先一覧");
    $baseSheet = clone $sheet;
    $startRow = $currentRow = 3;

    foreach($companies as $company) {
      $soloProprietorship =  ($company->solo_proprietorship==1) ? 'はい' : '' ;
     
      $zipCode = substr($company->zip_code,0,3).'-'.substr($company->zip_code,3,4);
      $headOfficeZipCode = substr($company->head_office_zip_code,0,3).'-'.substr($company->head_office_zip_code,3,4);

      $prefecture = isset($company->prefecture) ? config('pref')[$company->prefecture] : '';
      $headOfficePrefecture = isset($company->head_office_prefecture) ? config('pref')[$company->head_office_prefecture] : '';
      
      $paymentType = isset(config('common.payment_type')[$company->client->payment_type])
                         ? config('common.payment_type')[$company->client->payment_type] : '' ;
      $accountType = isset(config('common.account_type')[$company->supplier->account_type])
                         ? config('common.account_type')[$company->supplier->account_type] : '' ;

      $qualifiedInvoice = isset(config('common.qualified_invoice')[$company->qualified_invoice])
                         ? config('common.qualified_invoice')[$company->qualified_invoice] : $company->qualified_invoice ;
      $creditRank = isset(config('common.credit_rank')[$company->credit_rank])
                         ? config('common.credit_rank')[$company->credit_rank] : $company->credit_rank ;
      $creditSign = isset(config('common.credit_sign')[$company->credit_sign])
                         ? config('common.credit_sign')[$company->credit_sign] : $company->credit_sign ;

      $myNumberReceived = isset($company->supplier->my_number_received) ? config('common.my_number_received')[$company->supplier->my_number_received] : '';

      $registrationNumber = isset($company->registration_number) ? 'T'.$company->registration_number : '';
      $year = isset($company->est_year) ? $company->est_year.'年' : ''; 
      $month = isset($company->est_month) ? $company->est_month.'月' : ''; 
      $day = isset($company->est_day) ? $company->est_day.'日' : ''; 

      
      $currentColumn=1; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->id); // 取引先コード
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->name); // 取引先名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->kana); // フリガナ
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->abbreviation); // 略称
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->corporate_number); // 法人番号
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $soloProprietorship); // 個人事業主
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $qualifiedInvoice); // 適格請求書発行事業者
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $registrationNumber); // 登録番号
      // 取引事業所

      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $zipCode); // 郵便番号
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $prefecture); // 都道府県
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->city); // 市区町村
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->address); // 番地・ビル等
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->tel); // 電話番号
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->fax); // FAX番号
      // 本社所在地
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $headOfficeZipCode); // 本社所在地郵便番号
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $headOfficePrefecture); // 本社所在地都道府県
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->head_office_city); // 本社所在地市区町村
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->head_office_address); // 本社所在地番地・ビル等
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->head_office_tel); // 本社所在地電話番号
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->head_office_fax); // 本社所在地FAX番号
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->company_url); // URL

      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->user->name); // 弊社担当者
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->note); // 備考
      // 代表者
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->representative_position); // 代表者役職
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->representative_name); // 代表者氏名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->representative_email); // 代表者メールアドレス
      // 営業担当者
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->sales_dept);      // 営業担当者部署
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->sales_position);  // 営業担当者役職
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->sales_pic);       // 営業担当者氏名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->sales_email);     // 営業担当者メールアドレス

      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $year.$month.$day); // 設立年月日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->capital); // 資本金
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->industry); // 業種
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->number_of_employees); // 社員数
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->closing_month); // 決算月
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->business_item1); // 営業品目１
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->business_item2); // 営業品目２
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->business_item3); // 営業品目３
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->business_item4); // 営業品目４
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->business_item5); // 営業品目５

      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->dept); // 受注先担当者所属
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->position); // 受注先担当者役職
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->pic); // 受注先担当者名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->email); // 受注先担当者メールアドレス
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->transfer_to_name); // 振込先
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->cut_off_day); // 締め日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->payment_term); // サイト
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->client->payment_day); // 支払日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $paymentType); // 支払種類
      // 書類授受方法編集
      $bindName = "";$comma="";
      if (isset($company->client->delivery_method)) {
        $deliveryMethod = explode(",",$company->client->delivery_method);
        foreach ($deliveryMethod as $value) {
          $bindName = $bindName.$comma.config('common.delivery_method')[$value];
          $comma=",";
        }
      }
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $bindName); // 書類授受方法
      
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->dept); // 発注先担当者所属 
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->position); // 発注先担当者役職
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->pic); // 発注先担当者氏名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->email); // 発注先担当者メールアドレス
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->bank); // 振込先銀行名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->branch); // 振込先支店名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $accountType); // 振込種別
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->account_number); //　口座番号 
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->account_holder); // 口座名義人
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->cut_off_day); //  締め日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->payment_term); // サイト
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $company->supplier->payment_day); // 支払日
      // 書類授受方法編集
      $bindName = "";$comma="";
      if (isset($company->supplier->delivery_method)) {
        $deliveryMethod = explode(",",$company->supplier->delivery_method);
        foreach ($deliveryMethod as $value) {
          $bindName = $bindName.$comma.config('common.delivery_method')[$value];
          $comma=",";
        }
      }
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $bindName); // 書類授受方法
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $myNumberReceived); // マイナンバー
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $creditRank.$creditSign); // 与信情報
      //　行番号加算
      $currentRow++;
    }
    $currentRow--;
    $sheet->getStyle('A'.$startRow.':BM'.$currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN); 

    // ダウンロードファイル名
    $fileName = config('common.file.company_list.name');

    // ダウンロード
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'.$fileName.'"');
    header('Cache-Control: max-age=0');
    header('Cache-Control: max-age=1');
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Cache-Control: cache, must-revalidate');
    header('Pragma: public');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
  }
}
