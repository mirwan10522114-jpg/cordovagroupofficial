/*
 * Copyright (c) 2026 Kubai087. Licensed under the Kubai Icons License.
 * Lightweight browser runtime for Cordova Group bespoke Kubai Duotone hover motions.
 */
(function () {
  'use strict';

  var DURATION = 480;
  var STEP = 110;
  var BACK = 360;

  function bezier(x1, y1, x2, y2) {
    var cx = 3 * x1, bx = 3 * (x2 - x1) - cx, ax = 1 - cx - bx;
    var cy = 3 * y1, by = 3 * (y2 - y1) - cy, ay = 1 - cy - by;
    function sx(t) { return ((ax * t + bx) * t + cx) * t; }
    function sy(t) { return ((ay * t + by) * t + cy) * t; }
    function dx(t) { return (3 * ax * t + 2 * bx) * t + cx; }
    return function (x) {
      if (x <= 0) return 0;
      if (x >= 1) return 1;
      var t = x;
      for (var i = 0; i < 8; i++) {
        var e = sx(t) - x;
        if (Math.abs(e) < 1e-5) break;
        var d = dx(t);
        if (Math.abs(d) < 1e-6) break;
        t -= e / d;
      }
      return sy(t);
    };
  }

  var EASE = bezier(0.34, 1.56, 0.64, 1);
  var EASE_BACK = bezier(0.33, 1, 0.68, 1);
  var REST = { x: 0, y: 0, r: 0, s: 1, sx: 1, sy: 1, a: 1, w: 1 };
  var KEYS = Object.keys(REST);

  function inOut(t) {
    return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
  }

  function restOf(p) {
    return Object.assign({}, REST, p.rest || {});
  }

  function track(from, v, q, ease) {
    var pts = [from].concat(Array.isArray(v) ? v : [v]);
    var n = pts.length - 1;
    if (n === 1) return from + (pts[1] - from) * ease(q);
    var k = Math.min(n - 1e-9, q * n);
    var i = Math.floor(k);
    var t = k - i;
    return pts[i] + (pts[i + 1] - pts[i]) * (i === n - 1 ? ease(t) : inOut(t));
  }

  function stepCount(p) {
    var max = 1;
    for (var i = 0; i < KEYS.length; i++) {
      var val = p[KEYS[i]];
      if (Array.isArray(val) && val.length > max) max = val.length;
    }
    return max;
  }

  function getDuration(spec) {
    if (spec.ms) return spec.ms;
    var max = 1;
    var keys = Object.keys(spec.moves || {});
    for (var i = 0; i < keys.length; i++) {
      var c = stepCount(spec.moves[keys[i]]);
      if (c > max) max = c;
    }
    return DURATION + STEP * (max - 1);
  }

  function values(p, q, from, on) {
    var r = restOf(p);
    var out = {};
    for (var i = 0; i < KEYS.length; i++) {
      var k = KEYS[i];
      if (k in p || (p.rest && k in p.rest)) {
        var fVal = (from || r)[k];
        if (fVal === undefined) fVal = r[k];
        var target = on ? (k in p ? p[k] : r[k]) : r[k];
        out[k] = track(fVal, target, q, on ? EASE : EASE_BACK);
      }
    }
    return out;
  }

  function f(v) { return +v.toFixed(3); }
  function unit(v) { return f(Math.min(1, Math.max(0, v))); }

  function buildTransform(p, v) {
    function g(k) { return k in v ? v[k] : REST[k]; }
    var o = p.o || [8, 8];
    var s = g('s');
    var sx = s * g('sx');
    var sy = s * g('sy');
    return 'translate(' + f(g('x') + o[0]) + ' ' + f(g('y') + o[1]) + ') rotate(' + f(g('r')) + ') scale(' + f(sx) + ' ' + f(sy) + ') translate(' + (-o[0]) + ' ' + (-o[1]) + ')';
  }

  function attach(svg, spec) {
    var reduced = false;
    try { reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
    var moveKeys = Object.keys(spec.moves || {});
    var els = moveKeys.map(function (k) {
      return {
        p: spec.moves[k],
        list: Array.prototype.slice.call(svg.querySelectorAll('[data-l="' + k + '"]')),
        cur: restOf(spec.moves[k])
      };
    });
    var longMs = getDuration(spec);
    var on = false;
    var frame = 0;

    function paint(el) {
      var tf = buildTransform(el.p, el.cur);
      for (var i = 0; i < el.list.length; i++) {
        var node = el.list[i];
        node.setAttribute('transform', tf);
        if ('a' in el.p || (el.p.rest && el.p.rest.a !== undefined)) {
          node.setAttribute('opacity', String(unit(el.cur.a)));
        }
        if ('w' in el.p) {
          node.setAttribute('stroke-dasharray', unit(el.cur.w) + ' 2');
          node.setAttribute('stroke-opacity', el.cur.w < 0.01 ? '0' : '1');
        }
      }
    }

    els.forEach(function (el) {
      if (el.p.rest) paint(el);
    });

    return {
      hover: function (next) {
        var boolNext = Boolean(next);
        if (boolNext === on || !els.length) return;
        on = boolNext;
        cancelAnimationFrame(frame);
        var from = els.map(function (el) { return Object.assign({}, el.cur); });
        if (reduced) {
          els.forEach(function (el, idx) {
            el.cur = Object.assign({}, el.cur, values(el.p, 1, from[idx], on));
            paint(el);
          });
          return;
        }
        var run = on ? longMs : BACK;
        var t0 = performance.now();
        function tick(now) {
          var q = Math.min(1, Math.max(0, (now - t0) / run));
          els.forEach(function (el, idx) {
            el.cur = Object.assign({}, el.cur, values(el.p, q, from[idx], on));
            paint(el);
          });
          if (q < 1) frame = requestAnimationFrame(tick);
        }
        frame = requestAnimationFrame(tick);
      }
    };
  }

  var SPECS = {"kaaba":{"moves":{"1":{"a":[0.55,1]},"2":{"y":[-0.45,0],"o":[9.625,10.125]},"3":{"s":[1.12,1],"o":[5.25,10.75]}}},"moon-star":{"moves":{"0":{"y":[0.75,-0.5,0],"a":[0.3,1,1]},"1":{"s":[1,0.5,1.15,1],"r":[0,0,90,90],"o":[10.75,5.25]}}},"badge-verified":{"moves":{"0":{"r":36,"o":[8,8]},"1":{"w":[0,1]}}},"shield":{"moves":{"1":{"w":[0,0,1]},"all":{"y":[1,-0.5,0],"s":[0.9,1.04,1],"o":[8,15]}}},"users":{"moves":{"0":{"x":[1,0.75],"y":[-1.25,-1]}}},"calendar-check":{"moves":{"2":{"w":[0,1]}}},"calendar":{"moves":{"c0":{"y":[0.5,1.5],"r":[3,6],"a":[0.7,0],"o":[14,3.5]},"c1":{"y":[0.5,1.5],"r":[3,6],"a":[0.7,0],"o":[14,3.5]}}},"map-pin":{"moves":{"1":{"s":0.75},"2":{"s":[1.5,1.2]},"a0":{"rest":{"a":0},"s":[1,2.2],"a":[1,0]}}},"map":{"moves":{"0":{"sx":[0,1],"o":[5.667,8]},"2":{"sx":[0,1],"o":[10.333,8]}}},"building-office":{"moves":{"1":{"a":[0.2,1,1,1]},"2":{"a":[0.2,0.2,1,1]},"3":{"a":[0.2,0.2,0.2,1]}}},"phone-vibrate":{"moves":{"2":{"a":[1,0.3,1,0.3,1,1]},"3":{"a":[1,0.3,1,0.3,1,1]},"all":{"r":[-8,8,-6,6,-3,0]}},"ms":800},"message-circle":{"moves":{"1":{"y":[-1,0,0,0]},"2":{"y":[0,-1,0,0]},"3":{"y":[0,0,-1,0]}}},"camera-retro":{"moves":{"3":{"s":[0.4,1],"o":[8,9]}}},"circle-check":{"moves":{"1":{"w":[0,1]}}},"plane":{"moves":{"all":{"y":[-1,-1,1,0],"a":[1,0,0,1]}}},"compass":{"moves":{"1":{"r":[-40,25,-12,0],"o":[8,8]}},"ms":900},"search":{"moves":{"all":{"x":[-0.75,0.75,-0.4,0],"y":[0.75,-0.75,0.4,0]}}},"maximize":{"moves":{"1":{"x":-0.75,"y":-0.75},"2":{"x":0.75,"y":-0.75},"3":{"x":0.75,"y":0.75},"4":{"x":-0.75,"y":0.75}}},"square-arrow-right":{"moves":{"1":{"x":[1,0]}}},"square-arrow-left":{"moves":{"1":{"x":[-1,0]}}},"menu":{"moves":{"0":{"w":[0,1,1,1]},"1":{"w":[0,0,1,1]},"2":{"w":[0,0,0,1]}}},"circle-x":{"moves":{"1":{"w":[0,1,1]},"2":{"w":[0,0,1]}}},"luggage":{"moves":{"0":{"y":[-0.5,-0.5]},"all":{"r":[-6,-5],"o":[5.25,14.25]}}},"award":{"moves":{"1":{"sx":[-1,1,1],"o":[8,6]},"2":{"sx":[-1,1,1],"o":[8,6]}}},"book-open":{"moves":{"1":{"sy":[0.86,1],"o":[8,9]}}},"download":{"moves":{"1":{"y":[1.1,0]}}}};

  function initIcons() {
    var svgs = document.querySelectorAll('svg[data-duotone]');
    var triggerSelector = '.btn, .service-card, .cred-tile, .dock-tab, .adam-tab, .legal-badge, .airline-strip__hint, .office-card, .office-card__link, .top-utility__item, .journey-zoom-hint, .circle-btn, .menu-toggle, .mobile-drawer__close, .modal__close, .lightbox__close, .meta-chip, .check-list li';
    svgs.forEach(function (svg) {
      var name = svg.getAttribute('data-duotone');
      var spec = SPECS[name];
      if (!spec) return;
      var ctrl = attach(svg, spec);
      var host = svg.closest(triggerSelector) || svg;
      host.addEventListener('pointerenter', function (e) {
        if (e.pointerType === 'mouse') ctrl.hover(true);
      });
      host.addEventListener('pointerleave', function () {
        ctrl.hover(false);
      });
      host.addEventListener('focusin', function () {
        ctrl.hover(true);
      });
      host.addEventListener('focusout', function () {
        ctrl.hover(false);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initIcons);
  } else {
    initIcons();
  }
})();
