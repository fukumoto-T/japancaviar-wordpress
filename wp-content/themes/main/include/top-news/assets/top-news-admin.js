/* 管理画面「トップお知らせ」：追加 / 削除 / 並べ替え / 絞り込み
   - このページ限定で読み込む（既存テーマJSへ影響を与えない）
------------------------------------------ */
jQuery(function ($) {
  var $sel = $('.jc-tn-selected');

  $sel.sortable({
    items: '> li',
    cursor: 'move',
    placeholder: 'jc-tn-placeholder',
    forcePlaceholderSize: true
  });

  // 追加：候補 → 表示中（末尾）。ボタンを「削除」に変える
  $(document).on('click', '.jc-tn-add', function () {
    var $li = $(this).closest('.jc-tn-item');
    $(this).removeClass('jc-tn-add').addClass('jc-tn-remove').text('削除');
    $sel.append($li);
  });

  // 削除：表示中 → 候補（先頭）。ボタンを「追加」に戻す
  $(document).on('click', '.jc-tn-remove', function () {
    var $li = $(this).closest('.jc-tn-item');
    $(this).removeClass('jc-tn-remove').addClass('jc-tn-add').text('追加');
    $('.jc-tn-candidates').prepend($li);
  });

  // 候補のタイトル絞り込み（クライアント側）
  $('.jc-tn-filter').on('input', function () {
    var q = $(this).val().toLowerCase();
    $('.jc-tn-candidates .jc-tn-item').each(function () {
      var t = $(this).find('.jc-tn-title').text().toLowerCase();
      $(this).toggle(t.indexOf(q) !== -1);
    });
  });

  // 保存直前：表示中の data-id を上から順に集めて hidden へ反映
  $('form').on('submit', function () {
    var ids = $sel.find('.jc-tn-item').map(function () {
      return $(this).data('id');
    }).get();
    $('#jc_top_news_ids').val(ids.join(','));
  });

  // --- TOP専用サムネ：メディア選択／解除（⑧） ---
  var frame;
  $(document).on('click', '.jc-tn-thumb-pick', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.jc-tn-thumbpick');
    frame = wp.media({
      title: 'TOP用サムネイルを選択',
      multiple: false,
      library: { type: 'image' },
      button: { text: 'この画像を使う' }
    });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      var src = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
      $wrap.find('.jc-tn-thumb-input').val(a.id);
      $wrap.find('.jc-tn-thumb-preview').attr('src', src).show();
      $wrap.find('.jc-tn-thumb-clear').show();
    });
    frame.open();
  });

  $(document).on('click', '.jc-tn-thumb-clear', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.jc-tn-thumbpick');
    $wrap.find('.jc-tn-thumb-input').val('');
    $wrap.find('.jc-tn-thumb-preview').hide().attr('src', '');
    $(this).hide();
  });
});
