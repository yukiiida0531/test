							<!--item start-->
							<div class="item itemFlex paddingHalf borderNone" style="width:80%">
								<div class="input-field">
									<label></label>
									<div class="uploadWrap">
										<!-- uploadList start-->
										<div class="uploadList">
											<ul class="uploadFileList">
											@foreach($default->attachments as $attachment)
												<li>
												<div class="dynamicRow">
													<div class="checkbox">
													<a href="javascript:void(0);" class="deleteAttachment" tabindex="-1"></a>
															@php
																$fileSize = $sizeUnit = $target = '';
																if (!empty($attachment->file_size)) {
																	if($attachment->file_size < 1024*1024) {
																		$fileSize = floor($attachment->file_size/1024*100)/100;
																		$sizeUnit = 'KB';
																	}	else {
																		$fileSize = floor($attachment->file_size/1024/1024*100)/100;
																		$sizeUnit = 'MB';
																	}
																}
																$ext = strtolower(substr($attachment->file_name, strrpos($attachment->file_name, '.') + 1));
																$target = in_array($ext,config('common.inline_extention')) ? 'target="_blank"' : '';
															@endphp
															<!-- <span class="attachmentFile" data-filename="{{$attachment->file_name}}"><a href="{{url(\Storage::disk('public')->url($attachment->path.$attachment->file_name))}}" target="_blank">{{$attachment->file_name}}（{{$fileSize}}{{$sizeUnit}}）</a></span>-->
															<span class="filelist attachmentFile" data-filename="{{$attachment->file_name}}" data-file_size="{{$attachment->file_size}}"><a href="{{url('/download/'.$attachment->id)}}" {{$target}}>{{$attachment->file_name}}（{{$fileSize}}{{$sizeUnit}}）</a></span>
													</div>
												</div>
											@endforeach
											</ul>
											@for ($i=0; $i<5 ; $i++)
												@if ($errors->has('files.'.($i)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('files.'.($i)) }}</strong>
													</span>
												@endif
											@endfor
											@if ($errors->has('files'))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('files') }}</strong>
													</span>
											@endif
											@if (!empty(old('changeAttacment')))
													<span class="invalid-feedback" role="alert">
													<strong>添付資料は、もう一度、操作し直してください。</strong>
													</span>
											@endif
										</div>
										<!-- uploadList end-->

										<div class="uploadArea">
											<!-- dragWrap start-->
											<div class="dragWrap">
												<div id="drag-area">
												<p class="dropGuide1 dropOK1"></p>
												<p class="dropGuide2 dropOK2"></p>
													<label for="upload_files1" style="display:block;"><img src="{{asset('img/icon_toggle_white.svg')}}" alt=""  style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files1" name="files[]" multiple="multiple" style="display:block"></label>
													<label for="upload_files2" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files2" name="files[]" multiple="multiple"  style="display:none"></label>
													<label for="upload_files3" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files3" name="files[]" multiple="multiple" style="display:none"></label>
													<label for="upload_files4" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files4" name="files[]" multiple="multiple" style="display:none"></label>
													<label for="upload_files5" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files5" name="files[]" multiple="multiple" style="display:none"></label>
													<label for="upload_files6" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files6" name="files[]" multiple="multiple" style="display:none"></label>
													<label for="upload_files7" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files7" name="files[]" multiple="multiple" style="display:none"></label>
													<label for="upload_files8" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files8" name="files[]" multiple="multiple" style="display:none"></label>
													<label for="upload_files9" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files9" name="files[]" multiple="multiple" style="display:none"></label>
													<label for="upload_files10" style="display:none"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="" style="vertical-align:middle">ファイル選択<input type="file" class="upload_files" id="upload_files10" name="files[]" multiple="multiple" style="display:none"></label>
												</div>
											</div>
											<!-- dragWrap end-->
										</div>
										<!-- uploadArea end-->
									</div>
									<input type="hidden" id="changeAttacment" name="changeAttacment" value="">
								</div>
								<div class="deleteAttachmentList" style="diplay:none"></div>
							</div>
							<!--item end-->
