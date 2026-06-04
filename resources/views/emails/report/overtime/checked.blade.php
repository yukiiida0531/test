<html>
    <head>
        <title>【重要】残業時間のお知らせ</title>
    </head>
    <body>
{{$data['name']}} 様
<br>
<br>
{{$data['year']}}年{{$data['month']}}月の残業時間をお知らせします。<br>
月45時間を超えることのないように関係者と調整をお願いします。<br>
<br>
<br>
時間外労働時間： {{$data['total_over_time']}} 時間<br>
（残業： {{$data['over_time']}} 時間）<br>
（土日出勤： {{$data['holiday_working']}} 時間）<br>
<br>
※遅刻や早退をしている場合、時間外労働時間が実際とは異なる場合があります。
<br>
<br>
以上、内容をご確認下さい。<br>
<br>
    </body>
</html>
