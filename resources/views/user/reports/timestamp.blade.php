              <select class="browser-default" name="{{$select_name}}">
                <option value=""></option>
                @foreach(config('time.timestamp') as $time)
                <option value="{{old($select_name, $time)}}" @if($value==$time) selected @endif>{{$time}}</option>
                @endforeach
              </select>
