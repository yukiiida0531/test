<html>
    <head>
        <title>勤務報告書入力のお願い</title>
    </head>
    <body>
{{$data['name']}} 様
<br>
<br>
{{$data['year']}}年{{$data['month']}}月{{$data['day']}}日の日報が入力されていないか、入力が途中です。
<br>
<br>
@if ($data['work_place']==2)
<a href="{{url('user/reports')}}">{{url('user/reports')}}</a>
@else
<a href="{{url('user/reports/edit')}}">{{url('user/reports/edit')}}</a>
@endif
<br>
<br>
以上、内容をご確認下さい。<br>
<br>
    </body>
</html>
