/* 及时发 v2 · 交互 */
(function () {
  'use strict';

  function toast(msg) {
    var t = document.querySelector('.toast');
    if (!t) {
      t = document.createElement('div');
      t.className = 'toast';
      document.body.appendChild(t);
    }
    t.textContent = msg;
    t.classList.add('on');
    clearTimeout(t._timer);
    t._timer = setTimeout(function () { t.classList.remove('on'); }, 2200);
  }

  function setCartCount(n) {
    document.querySelectorAll('[data-cart-count]').forEach(function (el) {
      el.textContent = n;
    });
  }

  // 加入购物车
  document.addEventListener('click', function (ev) {
    var btn = ev.target.closest('[data-add-cart]');
    if (!btn) return;
    ev.preventDefault();
    var f = new FormData();
    f.append('kind', btn.dataset.kind || '');
    f.append('media_id', btn.dataset.mediaId || '');
    f.append('csrf', window.JF.csrf);
    btn.classList.add('is-off');
    fetch('/cart/add', { method: 'POST', body: f, headers: { 'X-Requested-With': 'fetch' } })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (j.ok) {
          setCartCount(j.count);
          toast('已加入购物车');
        } else {
          toast(j.msg || '加入失败');
        }
        btn.classList.remove('is-off');
      })
      .catch(function () { btn.classList.remove('is-off'); toast('网络异常，请重试'); });
  });

  // 详情页价格联动
  var calc = document.querySelector('[data-price-calc]');
  if (calc) {
    var base = parseInt(calc.dataset.base, 10);
    var addons = {
      image: parseInt(calc.dataset.image || '0', 10),
      home: parseFloat(calc.dataset.home || '0'),
      rush: parseFloat(calc.dataset.rush || '0'),
      weekend: parseFloat(calc.dataset.weekend || '0')
    };
    function refresh() {
      var total = base;
      if (calc.querySelector('[name="opt_image"]') && calc.querySelector('[name="opt_image"]').checked) total += addons.image;
      ['home', 'rush', 'weekend'].forEach(function (k) {
        var el = calc.querySelector('[name="opt_' + k + '"]');
        if (el && el.checked) total += Math.round(base * addons[k]);
      });
      var out = calc.querySelector('[data-total]');
      if (out) out.textContent = '¥' + (total / 100).toLocaleString('zh-CN', { maximumFractionDigits: 0 });
    }
    calc.addEventListener('change', refresh);
    refresh();
  }

  // 列表批量勾选
  var pickBoxes = document.querySelectorAll('[data-pick]');
  var pickBar = document.querySelector('[data-pickbar]');
  if (pickBoxes.length && pickBar) {
    var pickN = pickBar.querySelector('[data-pick-n]');
    var allBox = document.querySelector('[data-pick-all]');
    function picked() {
      return Array.prototype.filter.call(pickBoxes, function (b) { return b.checked; });
    }
    function sync() {
      var n = picked().length;
      if (pickN) pickN.textContent = n;
      pickBar.classList.toggle('on', n > 0);
      pickBoxes.forEach(function (b) {
        var row = b.closest('.media');
        if (row) row.classList.toggle('picked', b.checked);
      });
      if (allBox) allBox.checked = n === pickBoxes.length && n > 0;
    }
    pickBoxes.forEach(function (b) { b.addEventListener('change', sync); });
    if (allBox) {
      allBox.addEventListener('change', function () {
        pickBoxes.forEach(function (b) { b.checked = allBox.checked; });
        sync();
      });
    }
    pickBar.querySelector('[data-pick-clear]').addEventListener('click', function () {
      pickBoxes.forEach(function (b) { b.checked = false; });
      sync();
    });
    pickBar.querySelector('[data-pick-add]').addEventListener('click', function () {
      var list = picked();
      if (!list.length) return;
      var f = new FormData();
      f.append('csrf', window.JF.csrf);
      list.forEach(function (b) { f.append('picks[]', b.value); });
      fetch('/cart/add-batch', { method: 'POST', body: f, headers: { 'X-Requested-With': 'fetch' } })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (j.ok) {
            setCartCount(j.count);
            pickBoxes.forEach(function (b) { b.checked = false; });
            sync();
            toast('已加入 ' + j.added + ' 项' + (j.failed ? '，' + j.failed + ' 项不可售' : ''));
          } else {
            toast(j.msg || '加入失败');
          }
        })
        .catch(function () { toast('网络异常或会话过期，请刷新重试'); });
    });
    sync();
  }

  // 统一错误提示
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      if (!confirm(el.dataset.confirm)) { ev.preventDefault(); }
    });
  });
})();
