              <select class="browser-default selectHoliday {{$errors->has('holiday_class.'.$index)?' is-invalid':''}}" name="{{$select_name.'['.$index.']'}}">
                <option value=""></option>
                @foreach(config('common.holiday_type')[$type]['classes'] as $class)
                <option value="{{old($select_name.'['.$index.']', $class)}}" @if($value==$class) selected @endif>{{config('common.holiday_class')[$class]}}</option>
                @endforeach
              </select>
