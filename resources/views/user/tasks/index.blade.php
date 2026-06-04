<!doctype html>
<html lang="ja">
  <head>
    <title>作業一覧</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/css/bootstrap.min.css" integrity="sha384-PsH8R72JQ3SOdhVi3uxftmaW6Vc51MKb0q5P2rRUpPvrszuE4W1povHYgTpBfshb" crossorigin="anonymous">
  </head>
  <body class="p-3">
    <h1>作業一覧</h1>
    <a href="{{url('/user/tasks')}}">すべての作業</a><br><br>
    <table border=1>
      <tr>
        <td>あるかも</td>
        <td>進行中</td>
        <td>完了</td>
      </tr>
      <tr>
        <td valign="top">
          @foreach($tasks['todo'] as $task)
          責任者：{{$task->projectDetail->representative->name}} <br>
          案件：[{{$task->projectDetail->full_id}}]{{$task->projectDetail->subject}} <br>
          作業：{{$task->task_number}}.{{$task->task->name}} <br>
          {{$task->started_date}}～{{$task->ended_date}} <br>
          進捗：未着手 <br>
          担当：<a href="{{url('/user/tasks/'.$task->user->employee_code)}}">{{$task->user->name}}</a> <br>
          ---------------------------------------------------<br><br>
          @endforeach
        </td>
        <td valign="top">
          @foreach($tasks['doing'] as $task)
          責任者：{{$task->projectDetail->representative->name}} <br>
          案件：[{{$task->projectDetail->full_id}}]{{$task->projectDetail->subject}} <br>
          作業：{{$task->task_number}}.{{$task->task->name}} <br>
          {{$task->started_date}}～{{$task->ended_date}} <br>
          進捗：{{$task->projectWorkingTimes[$task->projectWorkingTimes->count()-1]->progress_rate}}％<br>
          担当：<a href="{{url('/user/tasks/'.$task->user->employee_code)}}">{{$task->user->name}}</a> <br>
          ---------------------------------------------------<br><br>
          @endforeach
        </td>
        <td valign="top">
          @foreach($tasks['done'] as $task)
          責任者：{{$task->projectDetail->representative->name}} <br>
          案件：[{{$task->projectDetail->full_id}}]{{$task->projectDetail->subject}} <br>
          作業：{{$task->task_number}}.{{$task->task->name}} <br>
          {{$task->started_date}}～{{$task->ended_date}} <br>
          進捗：{{$task->projectWorkingTimes[$task->projectWorkingTimes->count()-1]->progress_rate}}％<br>
          担当：<a href="{{url('/user/tasks/'.$task->user->employee_code)}}">{{$task->user->name}}</a> <br>
          ---------------------------------------------------<br><br>
          @endforeach
        </td>
      </tr>
    </table>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
  </body>
</html>
