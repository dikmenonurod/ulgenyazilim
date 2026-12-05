/* Ülgen Panel — yönetim ekranı etkileşimleri */
jQuery(function($){
  var T=window.ULGEN_ADMIN||{};
  /* Liste alanları: satır ekle, sil, sürükleyerek sırala */
  $(".ulgen-list").sortable({handle:".ulgen-handle",axis:"y"});
  $(document).on("click",".ulgen-add",function(){
    var $l=$(this).prev(".ulgen-list"),name=$l.data("name");
    var $li=$('<li><span class="ulgen-handle dashicons dashicons-menu" aria-hidden="true"></span><input type="text" class="regular-text"><button type="button" class="button-link ulgen-del"><span class="dashicons dashicons-trash"></span></button></li>');
    $li.find("input").attr("name",name);$l.append($li);$li.find("input").trigger("focus");
  });
  $(document).on("click",".ulgen-del",function(){
    var $l=$(this).closest(".ulgen-list");
    if($l.children().length>1){$(this).closest("li").remove()}else{$(this).siblings("input").val("")}
  });
  $(document).on("keydown",".ulgen-list input",function(e){
    if(e.key==="Enter"){e.preventDefault();$(this).closest(".ulgen-list").next(".ulgen-add").trigger("click")}
  });
  /* Görsel alanı: Ortam Kütüphanesi */
  $(document).on("click",".ulgen-image-pick",function(e){
    e.preventDefault();var $w=$(this).closest(".ulgen-image");
    var frame=wp.media({title:$w.data("title")||T.pick,button:{text:T.use},library:{type:"image"},multiple:false});
    frame.on("select",function(){var a=frame.state().get("selection").first().toJSON();
      var url=(a.sizes&&a.sizes.medium?a.sizes.medium.url:a.url);
      $w.find("input[type=hidden]").val(a.id);$w.find(".ulgen-image-prev").html('<img src="'+url+'" alt="">');$w.find(".ulgen-image-clear").prop("hidden",false)});
    frame.open();
  });
  $(document).on("click",".ulgen-image-clear",function(){
    var $w=$(this).closest(".ulgen-image");$w.find("input[type=hidden]").val("");$w.find(".ulgen-image-prev").html("<span>"+T.none+"</span>");$(this).prop("hidden",true);
  });
  /* Paket: yıllık fiyat önizlemesi */
  function tl(n){return "₺"+Math.round(n).toLocaleString("tr-TR")}
  $(".ulgen-yearly").each(function(){var $p=$(this),$i=$("#"+$p.data("for"));
    function up(){var m=parseFloat($i.val())||0;$p.text(m?T.yearly.replace("%1$s",tl(m*10)).replace("%2$s",tl(m*10/12)):"")}
    $i.on("input",up);up()});
  /* Ayarlar: renk seçici ve kod editörü */
  if($.fn.wpColorPicker)$(".ulgen-color").wpColorPicker();
  if(window.wp&&wp.codeEditor&&window.ULGEN_CODE){$(".ulgen-code").each(function(){
    var s=$(this).data("mode")==="text/css"?ULGEN_CODE.css:ULGEN_CODE.html;if(s&&!this.readOnly)wp.codeEditor.initialize(this,s)})}
  /* Demo içe aktarma onayı */
  $("#ulgen-demo-form").on("submit",function(e){if($(this).find("input[name=mode]:checked").val()==="replace"&&!confirm(T.confirm))e.preventDefault()});
  $("#ulgen-json-form").on("submit",function(e){if(!confirm(T.confirmJson))e.preventDefault()});
});
