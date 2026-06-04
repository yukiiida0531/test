<?php
return array(
 'system_mail_address' => [
   [
     'name' => 'システム管理者(TEST)',
     'email' => 'y.nozaki@prime-gr.jp',
   ]
 ],
// ※webreq_mail_addressは使用されていない
 'webreq_mail_address' => [
   [
     'name' => '経営企画部(TEST)',
     'email' => 'y.nozaki@prime-gr.jp',
   ],
 ],
 'webreq_card_mail_address' => [
   [
     'name' => 'Web営業企画2(TEST)',
     'email' => 'y.nozaki@prime-gr.jp',
   ],
 ],
  'approval_mail_address' => [
    [
      'name' => '稟議書管理者(TEST)',
      'email' => 'y.nozaki@prime-gr.jp',
    ],
  ],

  'select_caption' => [
    '' => '選択してください。',
  ],

  'pageSize' => 20,

  'file' => [
    'quotation' => [
      'name' => '見積書_%s.xlsx',
      'detailSize' => 20,
    ],
    'bill' => [
      'name' => '請求書・納品書_%s.xlsx',
      'detailSize' => 20,
    ],
    'totalbill' => [
      'name' => '請求書・納品書_%s.xlsx',
      'detailSize' => 20,
    ],
    'monthly_report' => [
      'name' => '%s%s(%s)%s_月報.xlsx',
    ],
    'monthly_report_multiple' => [
      'name' => '%s%s_%s_%s_月報.xlsx',
    ],
    'aggregate_working_report' => [
      'name' => '年度_社員別労働時間一覧表.xlsx',
    ],
    'aggregate_attendance_summary' => [
      'name' => '年度_社員別労働時間一覧表②.xlsx',
    ],
    'aggregate_attendance_book' => [
      'name' => '年度_出勤簿.xlsx',
    ],
    'approval_general' => [
      'name' => '稟議書（一般）_%s.xlsx',
    ],
    'approval_outsource' => [
      'name' => '稟議書（外注）_%s.xlsx',
    ],
    'approval_server' => [
      'name' => '稟議書（サーバー関連）_%s.xlsx',
    ],
    'approval_company' => [
      'name' => '稟議書（新規取引口座開設）_%s.xlsx',
    ],
    'order_of_outsource' => [
      'name' => '契約_%s_注文書.xlsx',
    ],
    'company_list' => [
      'name' => '取引先一覧表.xlsx',
    ],
    'keiribank_list' => [
      'name' => '入金予定一覧_%s%s月期_%s.xlsx',
    ],
    'holidaywebrequest' => [
      'name' => '休暇申請一覧表.xlsx',
    ],
  ],

  'payment_type' => [
    '1' => '振込',
    '2' => '現金',
    '3' => '小切手',
    '4' => '手形',
  ],

  'account_type' => [
    '1' => '普通',
    '2' => '当座',
  ],

  'transfer_to' => [
    '10' => [
      'type' => '1',
      'name' => '三条信用金庫',
      'short_name' => '三条信用金庫',
      'bind_name' => '三条',
      'display_type' => '1',
      'info' => [
        'P' => [
          'info1' => '三条信用金庫　新潟支店　　　（普）8321444',
        ],
        'T' => [
          'info1' => '三条信用金庫　新潟支店　　　（普）8324638',
        ],
        'M' => [
          'info1' => '三条信用金庫　新潟支店　　　（普）8322953',
        ],
        'H' => [
          'info1' => '三条信用金庫　新潟支店　　　（普）8332231',
        ],
      ],
    ],
    '11' => [
      'type' => '1',
      'name' => '第四北越銀行・出来島中央支店',
      'short_name' => '第四北越銀行',
      'bind_name' => '四北',
      'display_type' => '1',
      'info' => [
        'P' => [
          'info1' => '第四北越銀行　出来島中央支店（普）0235057',
        ],
        'T' => [
          'info1' => '第四北越銀行　出来島中央支店（普）0232853',
        ],
        'M' => [
          'info1' => '第四北越銀行　出来島中央支店（普）0240432',
        ],
        'H' => [
          'info1' => '第四北越銀行　出来島中央支店（普）0259275',
        ],
      ],
    ],
    '12' => [
      'type' => '1',
      'name' => '大光銀行',
      'short_name' => '大光銀行',
      'bind_name' => '大光',
      'display_type' => '1',
      'info' => [
        'P' => [
          'info1' => '大光銀行　新潟駅前支店（普）3500982',
        ],
        'T' => [
          'info1' => '大光銀行　新潟駅前支店（普）3513971',
        ],
        'M' => [
          'info1' => '大光銀行　新潟駅前支店（普）3502682',
        ],
        'H' => [
          'info1' => '大光銀行　新潟駅前支店（普）3504856',
        ],
      ],
    ],
    '30' => [
      'type' => '3',
      'name' => '口座引落',
      'short_name' => '口座引落',
      'bind_name' => '引落',
      'display_type' => '1',
      'info' => [
        'P' => [
          'info1' => 'ご指定の口座から月末日（休日の場合は翌営業日）',
          'info2' => 'に引落させていただきます。',
        ],
        'M' => [
          'info1' => 'ご指定の口座から月末日（休日の場合は翌営業日）',
          'info2' => 'に引落させていただきます。',
        ],
        'T' => [
          'info1' => 'ご指定の口座から月末日（休日の場合は翌営業日）',
          'info2' => 'に引落させていただきます。',
        ],
        'H' => [
          'info1' => 'ご指定の口座から月末日（休日の場合は翌営業日）',
          'info2' => 'に引落させていただきます。',
        ],
      ],
    ],
    '02' => [
      'type' => '0',
      'name' => '現金',
      'short_name' => '現金',
      'bind_name' => '現金',
      'display_type' => '0',
      'info' => [
        'P' => [
          'info1' => '',
          'info2' => '',
        ],
        'M' => [
          'info1' => '',
          'info2' => '',
        ],
        'T' => [
          'info1' => '',
          'info2' => '',
        ],
        'H' => [
          'info1' => '',
          'info2' => '',
        ],
      ],
    ],
    '03' => [
      'type' => '0',
      'name' => '小切手',
      'short_name' => '小切手',
      'bind_name' => '小切手',
      'display_type' => '0',
      'info' => [
        'P' => [
          'info1' => '',
          'info2' => '',
        ],
        'M' => [
          'info1' => '',
          'info2' => '',
        ],
        'T' => [
          'info1' => '',
          'info2' => '',
        ],
        'H' => [
          'info1' => '',
          'info2' => '',
        ],
      ],
    ],
    '04' => [
      'type' => '0',
      'name' => '手形',
      'short_name' => '手形',
      'bind_name' => '手形',
      'display_type' => '0',
      'info' => [
        'P' => [
          'info1' => '',
          'info2' => '',
        ],
        'M' => [
          'info1' => '',
          'info2' => '',
        ],
        'T' => [
          'info1' => '',
          'info2' => '',
        ],
        'H' => [
          'info1' => '',
          'info2' => '',
        ],
      ],
    ],
    '19' => [
      'type' => '1',
      'name' => '（旧第四）第四北越銀行',
      'short_name' => '（旧第四）第四北越銀行',
      'bind_name' => '旧第四',
      'display_type' => '2',
      'info' => [
        'P' => [
          'info1' => '',
        ],
        'T' => [
          'info1' => '',
        ],
        'M' => [
          'info1' => '',
        ],
        'H' => [
          'info1' => '',
        ],
      ],
    ],
  ],

  'client_default_transfer_to' => '11',
  
  'progress' => [
    '1' => '商談',
    '2' => '見積',
    '4' => '失注',
    '8' => '受注',
    '9' => '完了',
  ],

  'progress_color' => [
    '1' => '#FFFFF',
    '2' => '#99CCFF',
    '4' => '#C0C0C0',
    '8' => '#FFFF00',
    '9' => '#FFCC00',
  ],

  'billStatus' => [
    '1' => '未請求',
    '2' => '請求済',
    '21' => '売上報告済',
    '3' => '入金済',
    '31' => '入金報告済',
    '19' => '請求なし',
  ],

  'billStatusWithoutDeposit' => [
    '1' => '未請求',
    '2' => '請求済',
  ],

  'bill_status_color' => [
    '1' => '#FFFFFF',
    '2' => '#FFFF00',
    '3' => '#FFCC00',
    '21' => '#FFFF00',
    '31' => '#FFCC00',
    '19' => '#FFFFFF',
  ],
  'accountedStatus' => [
    '1' => '計上済',
    '0' => '未計上',
  ],

  'paymentStatus' => [
    '0' => '未払い',
    '1' => '支払済',
  ],

  'payment_status_color' => [
    '0' => '#FFFFFF',
    '1' => '#FFCC00',
  ],

  'cs' => [
    '1' => '受注',
    '2' => '発注',
    '3' => '受注・発注',
  ],

  'approval_rank' => [
    '1' => [
      'name' => 'president',
      'all' => true,
    ],
    '2' => [
      'name' => 'keiei1',
      'all' => true,
    ],
    '3' => [
      'name' => 'keiei2',
      'all' => true,
    ],
    '6' => [
      'name' => 'keiei3',
      'all' => true,
    ],
    '4' => [
      'name' => 'general_manager',
      'all' => false,
    ],
    '5' => [
      'name' => 'manager',
      'all' => false,
    ],
    '9' => [
      'name' => 'member',
      'all' => false,
    ],
  ],

  'employee_statuses' => [
    '1' => '正社員',
    '2' => '契約社員',
  ],

  'holiday_type' => [
    '1' => [
      'name' => '有給休暇',
      'classes' => [1,2,3],
    ],
    '2' => [
      'name' => '振替休暇',
      'classes' => [1,2,3],
    ],
    '3' => [
      'name' => '特別休暇',
      'classes' => [1],
    ],
    '4' => [
      'name' => '慶弔休暇',
      'classes' => [1],
    ],
    '9' => [
      'name' => '欠勤',
      'classes' => [1],
    ],
  ],

  'holiday_class' => [
    '1' => '全休',
    '2' => '半休(午前)',
    '3' => '半休(午後)',
  ],

  'tardy_type' => [
    '1' => '遅刻',
    '2' => '早退',
    '3' => '外出',
  ],

  'public_and_private_type' => [
    '1' => '公用',
    '2' => '私用',
  ],

  'bill_type' => [
    '0' => '請求なし',
    '1' => '通常請求',
    '2' => '定期請求',
  ],

  'bill_interval' => [
    '1' => '毎月',
    '2' => '2ヶ月',
    '3' => '3ヶ月',
    '6' => '6ヶ月',
    '12' => '12ヶ月',
    '90' => '半月(15日/月末)',
  ],

  'bill_display_month' => [
    '1' => [
      'name' => '請求月',
      'value' => '0',
    ],
    '2' => [
      'name' => '請求月の翌月（前払い）',
      'value' => '-1',
    ],
    '3' => [
      'name' => '請求月の前月（後払い）',
      'value' => '1',
    ],
  ],

  'total_bill_detail_type' => [
    '1' => '見出し',
    '2' => '消費税',
    '3' => '品名',
  ],

  'evm_type' => [
    '1' => '見積ベース',
    '2' => '社内単価ベース',
  ],

  'default_base_time' => [
    'started_date' => '2020-04-01',
    'ended_date' => '2030-03-31',
    'start_time' => '09:00',
    'am_end_time' => '14:00',
    'pm_start_time' => '14:00',
    'end_time' => '18:00',
    'break_start_time1_h' => '12',
    'break_start_time1_m' => '00',
    'break_end_time1_h' => '13',
    'break_end_time1_m' => '00',
    'break_start_time2_h' => '18',
    'break_start_time2_m' => '00',
    'break_end_time2_h' => '18',
    'break_end_time2_m' => '30',
    'break_start_time3_h' => '22',
    'break_start_time3_m' => '00',
    'break_end_time3_h' => '22',
    'break_end_time3_m' => '30',
    'break_start_time4_h' => '25',
    'break_start_time4_m' => '30',
    'break_end_time4_h' => '26',
    'break_end_time4_m' => '00',
    'break_start_time5_h' => '29',
    'break_start_time5_m' => '00',
    'break_end_time5_h' => '29',
    'break_end_time5_m' => '30',
    'break_start_time6_h' => '',
    'break_start_time6_m' => '',
    'break_end_time6_h' => '',
    'break_end_time6_m' => '',
  ],

  'work_place' => [
    '1' => '社内勤務',
    '2' => '客先勤務',
    '3' => '在宅勤務',
  ],

  'project_search_type' => [
    'projects' => 'プロジェクト一覧',
    'suppliers' => '発注一覧',
    'tasks' => 'タスク一覧',
    'quotations' => '見積書一覧',
    'bills' => '請求書一覧',
    'bills_shipping' => '請求書発送日入力',
    'depositlist' => '入金予定一覧',
  ],

  'totalbill_search_type' => [
    'totalbills' => '合計請求書一覧',
  ],

  'company_search_type' => [
    'companies' => '取引先一覧',
  ],

  'report_search_type' => [
    'reports' => '勤務報告書一覧',
    'employees' => '社員一覧',
  ],

  'employee_search_type' => [
    'employees' => '社員マスタ管理',
  ],

  'dept_search_type' => [
    'depts' => '部署マスタ管理',
  ],

  'holiday_search_type' => [
    'holidays' => '休業日マスタ管理',
  ],

  'leaves_search_type' => [
    'leaves' => '休業休職一覧',
  ],
  'paidholidays_search_type' => [
    'paidholidays' => '有給休暇管理台帳',
  ],
  'setting_search_type' => [
    'settings' => 'システム設定一覧',
  ],
  'segment_search_type' => [
    'segments' => 'セグメント管理',
  ],
  'deptsegment_search_type' => [
    'deptsegments' => 'セグメント管理',
  ],
  'enrollment_type' => [
    '1' => '在職者',
    '2' => '退職者',
    '3' => '在職者／退職者',
  ],

  'cost_rank' => [
    '1' => [
      'name' => 'PM',
      'cost' => 5625,
    ],
    '2' => [
      'name' => 'SE1',
      'cost' => 4688,
    ],
    '3' => [
      'name' => 'SE2',
      'cost' => 4063,
    ],
    '4' => [
      'name' => 'PG1',
      'cost' => 3750,
    ],
    '5' => [
      'name' => 'PG2',
      'cost' => 3125,
    ],
    '6' => [
      'name' => 'PG3',
      'cost' => 2500,
    ],
    '7' => [
      'name' => 'OP',
      'cost' => 2188,
    ],
  ],
  'biginning_month' => 4,
  'web_payslip' => [
    '1' => [
      'name' => '利用する',
      'default' => '1',
    ],
    '0' => [
      'name' => '利用しない',
      'default' => '0',
    ],
  ],
  'web_payslip_label' => '給与明細クラウド',
  'web_payslip_URL' => 'https://payroll.moneyforward.com/session/new',

  'over_time_limit' => 30,

  'contract_type' => [
    '10' => '元請',
    '20' => '下請',
    '30' => '商品開発',
    '40' => '間接費',
  ],
  
  'approval_search_type' => [
    'approvals' => '稟議書一覧',
  ],
  'approval_server_search_type' => [
    'server' => '稟議書明細一覧(ﾚﾝﾀﾙｻｰﾊﾞｰ関連)',
  ],

  'application_type' => [
    '1' => [
      'name' => '一般',
      'class' => '',
    ],
    '2' => [
      'name' => '外注申請',
      'class' => '11',
    ],
    // '3' => [
    //   'name' => '外注構内作業者申請',
    //   'class' => '12',
    // ],
    '4' => [
      'name' => 'レンタルサーバー関連',
      'class' => '10',
    ],
    '5' => [
      'name' => '新規取引口座',
      'class' => '',
    ],
  ],

  'application_class' => [
    '10' => '仕入',
    '11' => '外注',
    '20' => '事務用品費',
    '21' => '備品消耗品費',
    '22' => '新聞図書費',
    '32' => '会議費',
    '52' => '接待交際費',
    '50' => '広告宣伝費',
    '31' => '研修費',
    '30' => '諸会費',
    '33' => '通信費',
    '60' => '支払報酬額',
    '62' => '支払手数料',
    '64' => '保険料',
    '42' => '福利厚生費',
    '40' => '旅費交通費',
    '70' => '附属設備',
    '90' => '雑費',
    '65' => '雑給',
  ],

  'payment_method' => [
    '10' => 'カード決済',
    '21' => '現金(支払期限)',
    '22' => '現金(定時払)',
    '31' => '銀行振込(支払期限)',
    '32' => '銀行振込(定時払)',
    '33' => '口座振替',
  ],
  'payment_method_simple' => [
    '10' => 'カード',
    '21' => '現金',
    '31' => '銀行振込',
    '90' => '支払なし',
  ],

  'flow_status' => [
    '1' => '新規登録',
    '2' => '更新',
    '10' => '申請',
    '11' => '取戻',
    '19' => '取消',
    '18' => '与信登録',
    '20' => '承認',
    '30' => '決裁',
    '39' => '決裁取消',
    '12' => '差戻',
    '13' => '却下',
    '40' => '共有',
    '14' => '修正申請',
    '99' => '削除',
  ],
  'flow_status_color' => [
    '1' => '#6bc240',
    '2' => '#6bc240',
    '10' => '#6bc240',
    '11' => '#ffa726',
    '19' => '#F5667E',
    '18' => '#6bc240',
    '20' => '#6bc240',
    '30' => '#6bc240',
    '39' => '#F5667E',
    '12' => '#ffa726',
    '13' => '#F5667E',
    '40' => '#64B5F6',
    '14' => '#6bc240',
    '99' => '#F5667E',
  ],


  'tax_class' => [
    '1' => [
      'tax_name' => '10％',
      'tax_rate' => '10',
    ],
    '2' => [
      'tax_name' => '8％',
      'tax_rate' => '8',
    ],
    '5' => [
      'tax_name' => '非課税',
      'tax_rate' => '0',
    ],
    '6' => [
      'tax_name' => '不課税',
      'tax_rate' => '0',
    ],
    '9' => [
      'tax_name' => 'その他',
      'tax_rate' => '0',
    ],
  ],
  'flow_rank' => [
    '1' => '戦略会議',
    '2' => '会長',
    '3' => '社長',
    '4' => '担当役員',
    '5' => '担当部長',
    '6' => '管理職',
    '9' => 'メンバ',
    '10' => '経営企画',
  ],
  'sundry_company_id' => '0',
  'sundry_prefix' => '(諸)',
  'contract_class' => [
    '1' => '業務委託',
    '2' => '派遣',
  ],
  'contract_registry' => [
    '1' => '新規',
    '2' => '更新',
  ],
  'application_registry' => [
    '1' => '新規',
    '2' => '修正',
  ],
  'registry_type' => [
    '1' => '新規',
    '2' => '既存',
  ],
  'confirmed_state' => [
    '1' => '確定',
    '2' => '暫定',
  ],
  'service_class' => [
    '1' => 'ドメイン',
    '2' => 'レンタルサーバー',
    '3' => 'ＳＳＬ',
    '9' => 'その他',
  ],
  'order_state' => [
    '1' => '発注済',
    '2' => '一部発注済',
    '0' => '未発注',
  ],
  'gross_profit_standard_margin' => '40.0',
  'gross_profit_minimum_margin' => '20.0',
  'gross_profit_standard_amount_server' => '15000',
  'gross_profit_minimum_amount_server' => '7500',
  'primenet_company_id' => '25',
  'upload_path' => [
    'approval' => 'attachment\\approval\\',
    'company' => 'attachment\\approval\\company\\',
  ],
  'public_path' => '\\public\\',
  'inline_extention' => ['pdf'],
  'overtime_limit_monthly' => '45',
  'overtime_limit_annual' => '360',
  'report_role_keiei' => ['1'],
  'invoice_start_date' => '2023-10-01',
  'credit_rank' => [
    '1' => 'A',
    '2' => 'B',
    '3' => 'C',
    '4' => 'D',
    '5' => 'E1',
    '6' => 'E2',
    '7' => 'F1',
    '8' => 'F2',
    '9' => 'F3',
    '10' => 'G',
    '99' => '未登録',
  ],
  'credit_sign' => [
    '1' => '↑',
    '2' => '↗',
    '3' => '→',
    '4' => '↘',
    '5' => '↓',
  ],
  'approval_type' => [
    'approval' => '0',
    'company' => '0', // 稟議書番号体系を変える場合、1を設定
  ],
  'qualified_invoice' => [
    '1' => '登録済',
    '0' => '未登録', 
  ],
  'taiko_bank_code' => '12',
  'group_company_abbreviation' => [
    'H' => 'PG',
    'P' => 'Pnet',
    'M' => 'P&M',
    'T' => 'PIT',
  ],
  'my_number_received' => [
    '0' => '未受領',
    '1' => '受領済',
  ],
  'delivery_method' => [
    '1' => '郵送',
    '2' => 'ＰＤＦ',
    '3' => '電子取引',
  ],
  'request_class' => [
    '1' => [
      'description' => '本人が結婚するとき(5日)',
      'max_days' => '5',
      'relationship' => '本人',
    ],
    '2' => [
      'description' => '子が結婚するとき(2日)',
      'max_days' => '2',
      'relationship' => '子',
    ],
    '3' => [
      'description' => '妻が出産するとき(2日)',
      'max_days' => '2',
      'relationship' => '妻',
    ],
    '4' => [
      'description' => '父母、配偶者または子が死亡したとき(5日)',
      'max_days' => '5',
      'relationship' => '父,母,配偶者,子',
    ],
    '5' => [
      'description' => '配偶者の父母または子の配偶者が死亡したとき(2日)',
      'max_days' => '2',
      'relationship' => '配偶者の父,配偶者の母,子の配偶者',
    ],
  ],
  'payment_plan' => [
    '1' => '月払い',
    '2' => '年払い',
    '9' => 'その他',
  ],
  'remote_deadline_time' => '1500',
  'remote_note' => '[在宅勤務]',
  'request_type' => [
    '1' => '申請',
    '2' => '修正',
  ],
  'working_report_alert' => [
    'overtimes' => '30',
    'holidayworks' => '3',
    'absences' => '3',
    'tardies' => '3',
  ],
  // 就業区分（週労働日数）
  'employment_class' => [
    '5' => '週5日勤務',
    '4' => '週4日勤務',
    '3' => '週3日勤務',
    '2' => '週2日勤務',
    '1' => '週1日勤務',
  ],
  // 出勤率計算方法
  'attendance_calculation' => [
    '1' => '自動',
    '2' => '手動',
  ],
  // 確定区分（出勤率）
  'confirmed_class' => [
    '1' => '未確定',
    '2' => '仮確定',
    '3' => '自動確定',
    '4' => '手動確定',
  ],
  'leave_type' => [
    '1' => [
      'name' => '産前産後休業',
      'working' => '1',
      'attendance' => '1',
    ],
    '2' => [
      'name' => '育児休業',
      'working' => '1',
      'attendance' => '1',
    ],
    '3' => [
      'name' => '介護休業',
      'working' => '1',
      'attendance' => '1',
    ],
    '4' => [
      'name' => '労災休業',
      'working' => '1',
      'attendance' => '1',
    ],
    '8' => [
      'name' => '休職',
      'working' => '1',
      'attendance' => '0',
    ],
    '9' => [
      'name' => '休職（出向）',
      'working' => '1',
      'attendance' => '1',
    ],
  ],
  'auto_note_pcode' => [
    '24P9703-01',
  ],
  // 確定区分（出勤率）
  'setting_attribute' => [
    '1' => '文字列',
    '2' => 'カンマ区切り配列',
    '3' => '数値',
    '4' => '日付',
  ],
  'initial_start_date' => '2020-04-01',
  'initial_end_date' => '2999-12-31',
  // 確定区分（出勤率）
  'relation_ship' => [
    '1' => '配偶者',
    '2' => '子',
    '3' => '父',
    '4' => '母',
    '5' => '兄',
    '6' => '弟',
    '7' => '姉',
    '8' => '妹',
    '9' => '孫',
    '10' => '祖父',
    '11' => '祖母',
    '12' => 'おじ',
    '13' => 'おば',
    '99' => 'その他',
  ],
  'gender' => [
    '1' => '男性',
    '2' => '女性',
    '3' => 'その他',
  ],

);
?>