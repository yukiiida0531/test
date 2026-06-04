$(function(){
	// フォーカスイン input
	$(document).on('focus', 'input', function() {
		if ($(this).hasClass('numeric')) {
			$(this).val(delComma($(this).val()));
		} else if ($(this).hasClass('date-format')) {
			if(window.matchMedia('(min-width:640px)').matches){
				$(this).val(delEditDate($(this).val())); 
			}
		}
		if(window.matchMedia('(min-width:640px)').matches){
			$(this).select();
		}
	// フォーカスアウト input
	}).on('blur', 'input', function() {
		if ($(this).hasClass('numeric')) {
			$(this).val(addComma($(this).val()));
		} else if ($(this).hasClass('date-format')) {
			$(this).val(editDate($(this).val()));
		}
	});
});
// カンマ編集
function addComma(num) {
	return String(num).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, '$1,');
}
// カンマ削除
function delComma(num) {
	return $.trim(num.replace(/,/g, '')); //カンマを空文字に置換
}
// 日付編集（yyyymmdd ⇒ yyyy-mm-dd）
function editDate(ymd) {
	if (ymd.length == 8 && $.isNumeric(ymd)) {
		return ymd.replace(/(\d{4})(\d{2})(\d{2})/g, "$1-$2-$3");
	} else {
		return ymd;
	}
}
// 日付区切り文字削除（yyyy-mm-dd ⇒ yyyymmdd）
function delEditDate(ymd) {
	return ymd.replace(/(\d{4})-(\d{2})-(\d{2})/g, "$1$2$3"); // 日付区切り文字削除
}
