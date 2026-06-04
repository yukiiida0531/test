              <select class="browser-default{{$errors->has($select_name)?' is-invalid':''}}" name="{{$select_name}}">
                <option value=""></option>
                @foreach(config('time.timestamp_working') as $time)
                <option value="{{$time}}" @if(old($select_name)==$time) selected @endif>{{$time}}</option>
                @endforeach
              </select>
