/* トップお知らせ横スクロール帯（バニラJS・jQuery非依存）
   - JS無効でも横スクロール自体は機能する（矢印・バーが動かないだけ）
   - 複数帯が将来増えても動くよう要素ごとに初期化
------------------------------------------ */
(function () {
  function init(root) {
    var track = root.querySelector('.top_news__track');
    var prev  = root.querySelector('.top_news__arrow--prev');
    var next  = root.querySelector('.top_news__arrow--next');
    var bar   = root.querySelector('.top_news__bar');
    var thumb = root.querySelector('.top_news__bar_thumb');
    if (!track) { return; }

    function step() {
      var card = track.querySelector('.top_news__card');
      if (!card) { return track.clientWidth * 0.8; }
      var cs = getComputedStyle(track);
      var gap = parseInt(cs.columnGap || cs.gap || 16, 10) || 16;
      return card.offsetWidth + gap;
    }

    function update() {
      var max = track.scrollWidth - track.clientWidth;
      if (bar && thumb) {
        var barW = bar.clientWidth;
        var w = max <= 0 ? barW : Math.max(24, barW * (track.clientWidth / track.scrollWidth));
        var x = max <= 0 ? 0 : (track.scrollLeft / max) * (barW - w);
        thumb.style.width = w + 'px';
        thumb.style.transform = 'translateX(' + x + 'px)';
      }
      if (prev) { prev.disabled = track.scrollLeft <= 1; }
      if (next) { next.disabled = track.scrollLeft >= (max - 1); }
    }

    if (prev) {
      prev.addEventListener('click', function () {
        track.scrollBy({ left: -step(), behavior: 'smooth' });
      });
    }
    if (next) {
      next.addEventListener('click', function () {
        track.scrollBy({ left: step(), behavior: 'smooth' });
      });
    }

    var ticking = false;
    track.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(function () { update(); ticking = false; });
        ticking = true;
      }
    }, { passive: true });
    window.addEventListener('resize', update);

    // ④ 矢印をサムネ画像の縦中央に置くため、実サムネ高さを CSS 変数へ反映
    function setThumbHeightVar() {
      var fig = track.querySelector('.top_news__thumb');
      if (fig) {
        root.style.setProperty('--tn-thumb-h', fig.getBoundingClientRect().height + 'px');
      }
    }
    setThumbHeightVar();
    window.addEventListener('resize', setThumbHeightVar);
    window.addEventListener('load', setThumbHeightVar); // 画像読込後のズレ防止

    // ③ スクロールバーのつまみをマウスドラッグで操作
    if (bar && thumb) {
      var dragging = false, startX = 0, startScroll = 0;

      thumb.addEventListener('pointerdown', function (e) {
        dragging = true; startX = e.clientX; startScroll = track.scrollLeft;
        try { thumb.setPointerCapture(e.pointerId); } catch (err) {}
        document.body.style.userSelect = 'none';
        e.preventDefault();
      });
      thumb.addEventListener('pointermove', function (e) {
        if (!dragging) { return; }
        var maxScroll = track.scrollWidth - track.clientWidth;
        var travel = bar.clientWidth - thumb.offsetWidth;
        if (travel <= 0 || maxScroll <= 0) { return; }
        track.scrollLeft = startScroll + (e.clientX - startX) * (maxScroll / travel);
      });
      function endDrag(e) {
        if (!dragging) { return; }
        dragging = false;
        try { thumb.releasePointerCapture(e.pointerId); } catch (err) {}
        document.body.style.userSelect = '';
      }
      thumb.addEventListener('pointerup', endDrag);
      thumb.addEventListener('pointercancel', endDrag);

      // トラックの余白クリックでジャンプ
      bar.addEventListener('pointerdown', function (e) {
        if (e.target === thumb) { return; }
        var rect = bar.getBoundingClientRect();
        var travel = bar.clientWidth - thumb.offsetWidth;
        var maxScroll = track.scrollWidth - track.clientWidth;
        if (travel <= 0 || maxScroll <= 0) { return; }
        var ratio = Math.min(1, Math.max(0, (e.clientX - rect.left - thumb.offsetWidth / 2) / travel));
        track.scrollTo({ left: ratio * maxScroll, behavior: 'smooth' });
      });
    }

    update();
  }

  document.addEventListener('DOMContentLoaded', function () {
    var roots = document.querySelectorAll('.top_news');
    for (var i = 0; i < roots.length; i++) { init(roots[i]); }
  });
})();
