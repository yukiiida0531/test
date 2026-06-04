              <select name="{{$select_name}}">
                <option value=""></option>
                @foreach(config('time.progress') as $progress)
                <option value="{{old('$select_name', $progress)}}" @if($value==$progress) selected @endif>{{$progress}}</option>
                @endforeach
              </select>
