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

    update();
  }

  document.addEventListener('DOMContentLoaded', function () {
    var roots = document.querySelectorAll('.top_news');
    for (var i = 0; i < roots.length; i++) { init(roots[i]); }
  });
})();
