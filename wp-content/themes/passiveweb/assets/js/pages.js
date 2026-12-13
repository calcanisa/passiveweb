(function () {
  'use strict';

  var d = document;
  var w = window;
  var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function $(sel, ctx) {
    return (ctx || d).querySelector(sel);
  }

  function $$(sel, ctx) {
    return Array.prototype.slice.call((ctx || d).querySelectorAll(sel));
  }

  function el(tag, cls, text) {
    var node = d.createElement(tag);
    if (cls) {
      node.className = cls;
    }
    if (text) {
      node.textContent = text;
    }
    return node;
  }

  function safeUrl(url) {
    try {
      var u = new URL(String(url), w.location.href);
      return u.protocol === 'https:' || u.protocol === 'http:' ? u.href : '';
    } catch (e) {
      return '';
    }
  }

  function initFilters() {
    var group = $('[data-work-filters]');
    var cards = $$('[data-work-card]');
    if (!group || !cards.length) {
      return;
    }
    var buttons = $$('[data-work-filter]', group);
    function markLead() {
      var lead = false;
      cards.forEach(function (card) {
        card.classList.remove('is-lead');
        if (!card.hidden && !lead) {
          card.classList.add('is-lead');
          lead = true;
        }
      });
    }
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var slug = btn.getAttribute('data-work-filter');
        buttons.forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        cards.forEach(function (card) {
          var list = (card.getAttribute('data-services') || '').split(' ');
          card.hidden = slug !== '' && list.indexOf(slug) === -1;
          if (!card.hidden) {
            card.classList.add('is-in');
          }
        });
        markLead();
      });
    });
  }

  function initModal() {
    var modal = $('[data-work-modal]');
    var dataEl = d.getElementById('pw-work-data');
    if (!modal || !dataEl || typeof modal.showModal !== 'function') {
      return;
    }
    var projects = [];
    try {
      projects = JSON.parse(dataEl.textContent) || [];
    } catch (e) {
      return;
    }
    var track = $('[data-work-track]', modal);
    var thumbs = $('[data-work-thumbs]', modal);
    var count = $('[data-work-count]', modal);
    var prev = $('[data-work-prev]', modal);
    var next = $('[data-work-next]', modal);
    var visit = $('[data-work-visit]', modal);
    var opener = null;
    var index = 0;
    var total = 0;
    var raf = 0;

    function setText(sel, text) {
      var node = $(sel, modal);
      if (!node) {
        return;
      }
      node.textContent = text || '';
      node.hidden = !text;
    }

    function update(i) {
      index = Math.max(0, Math.min(total - 1, i));
      count.textContent = total > 1 ? (index + 1) + ' / ' + total : '';
      count.hidden = total < 2;
      prev.disabled = index === 0;
      next.disabled = index >= total - 1;
      prev.hidden = next.hidden = total < 2;
      $$('button', thumbs).forEach(function (b, n) {
        if (n === index) {
          b.setAttribute('aria-current', 'true');
          b.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: reduce ? 'auto' : 'smooth' });
        } else {
          b.removeAttribute('aria-current');
        }
      });
      var slides = track.children;
      for (var n = 0; n < slides.length; n++) {
        if (Math.abs(n - index) <= 1) {
          var img = slides[n].querySelector('img[data-src]');
          if (img) {
            img.src = img.getAttribute('data-src');
            if (img.getAttribute('data-srcset')) {
              img.srcset = img.getAttribute('data-srcset');
            }
            img.removeAttribute('data-src');
            img.removeAttribute('data-srcset');
          }
        }
      }
    }

    function go(i) {
      i = Math.max(0, Math.min(total - 1, i));
      track.scrollTo({ left: i * track.clientWidth, behavior: reduce ? 'auto' : 'smooth' });
      update(i);
    }

    function build(p) {
      track.textContent = '';
      thumbs.textContent = '';
      var images = Array.isArray(p.images) ? p.images : [];
      total = Math.max(1, images.length);
      if (!images.length) {
        var empty = el('li', 'pg-modal__slide pg-modal__slide--empty');
        empty.appendChild(el('span', 'pg-modal__none', p.host || p.title || ''));
        track.appendChild(empty);
      }
      images.forEach(function (img, n) {
        var src = safeUrl(img.src);
        if (!src) {
          return;
        }
        var li = el('li', 'pg-modal__slide');
        li.setAttribute('aria-roledescription', 'slide');
        li.setAttribute('aria-label', (n + 1) + ' of ' + images.length);
        var pic = el('img', 'pg-modal__img');
        pic.alt = img.alt || '';
        pic.decoding = 'async';
        if (img.w && img.h) {
          pic.width = img.w;
          pic.height = img.h;
        }
        pic.setAttribute('data-src', src);
        if (img.srcset) {
          pic.setAttribute('data-srcset', String(img.srcset));
          pic.sizes = '(max-width: 900px) 90vw, 65vw';
        }
        li.appendChild(pic);
        track.appendChild(li);
        if (images.length > 1) {
          var tli = el('li');
          var tb = el('button', 'pg-modal__thumb');
          tb.type = 'button';
          tb.setAttribute('aria-label', 'Show picture ' + (n + 1));
          var timg = el('img');
          timg.alt = '';
          timg.loading = 'lazy';
          timg.src = safeUrl(img.thumb) || src;
          tb.appendChild(timg);
          tb.addEventListener('click', function () {
            go(n);
          });
          tli.appendChild(tb);
          thumbs.appendChild(tli);
        }
      });
      total = Math.max(1, track.children.length);
      thumbs.hidden = total < 2;
      modal.classList.toggle('is-single', total < 2);
      setText('[data-work-tag]', p.tag);
      setText('[data-work-title]', p.title);
      setText('[data-work-text]', p.text);
      var services = $('[data-work-services]', modal);
      services.textContent = '';
      (Array.isArray(p.services) ? p.services : []).forEach(function (s) {
        services.appendChild(el('li', '', String(s)));
      });
      services.hidden = !services.children.length;
      if (visit) {
        var url = safeUrl(p.url);
        visit.hidden = !url;
        visit.href = url || '#';
      }
    }

    function open(i, trigger) {
      var p = projects[i];
      if (!p) {
        return;
      }
      opener = trigger || null;
      build(p);
      d.documentElement.classList.add('pg-modal-open');
      modal.showModal();
      track.scrollLeft = 0;
      update(0);
      track.focus({ preventScroll: true });
    }

    modal.addEventListener('close', function () {
      d.documentElement.classList.remove('pg-modal-open');
      track.textContent = '';
      thumbs.textContent = '';
      if (opener && d.body.contains(opener)) {
        opener.focus({ preventScroll: true });
      }
    });

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        modal.close();
      }
    });

    $('[data-work-close]', modal).addEventListener('click', function () {
      modal.close();
    });
    prev.addEventListener('click', function () {
      go(index - 1);
    });
    next.addEventListener('click', function () {
      go(index + 1);
    });

    track.addEventListener('scroll', function () {
      if (raf) {
        return;
      }
      raf = w.requestAnimationFrame(function () {
        raf = 0;
        var i = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
        if (i !== index) {
          update(i);
        }
      });
    }, { passive: true });

    modal.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        go(index + 1);
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        go(index - 1);
      } else if (e.key === 'Home') {
        e.preventDefault();
        go(0);
      } else if (e.key === 'End') {
        e.preventDefault();
        go(total - 1);
      }
    });

    w.addEventListener('resize', function () {
      if (modal.open) {
        track.scrollLeft = index * track.clientWidth;
      }
    });

    $$('[data-work-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        open(parseInt(btn.getAttribute('data-work-open'), 10), btn);
      });
    });

    $$('[data-work-card]').forEach(function (card) {
      var btn = $('[data-work-open]', card);
      var media = $('.pg-proj__media', card);
      if (btn && media) {
        media.addEventListener('click', function () {
          open(parseInt(btn.getAttribute('data-work-open'), 10), btn);
        });
      }
    });
  }

  function initHelp() {
    var help = $('[data-faq-help]');
    if (!help) {
      return;
    }
    var tabs = $$('[data-faq-tab]', help);
    var groups = $$('[data-faq-group]', help);
    var empty = $('[data-faq-empty]', help);
    var status = $('[data-faq-status]', help);
    var search = $('[data-faq-search]');
    var active = groups.length ? groups[0].id : '';
    help.classList.add('is-tabbed');

    function show(id) {
      active = id;
      tabs.forEach(function (t) {
        var on = t.getAttribute('data-faq-tab') === id;
        t.classList.toggle('is-active', on);
        if (on) {
          t.setAttribute('aria-current', 'true');
        } else {
          t.removeAttribute('aria-current');
        }
      });
      groups.forEach(function (g) {
        g.hidden = g.id !== id;
      });
    }

    tabs.forEach(function (t) {
      t.addEventListener('click', function (e) {
        e.preventDefault();
        if (search && search.value) {
          search.value = '';
          filter('');
        }
        show(t.getAttribute('data-faq-tab'));
        if (w.innerWidth < 900) {
          var main = $('.pg-help__main', help);
          if (main) {
            main.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
          }
        }
      });
    });

    function filter(q) {
      q = q.trim().toLowerCase();
      if (!q) {
        help.classList.remove('is-searching');
        $$('[data-faq-item]', help).forEach(function (item) {
          item.hidden = false;
        });
        empty.hidden = true;
        status.textContent = '';
        show(active);
        return;
      }
      help.classList.add('is-searching');
      var words = q.split(/\s+/);
      var found = 0;
      groups.forEach(function (g) {
        var inGroup = 0;
        $$('[data-faq-item]', g).forEach(function (item) {
          var text = item.textContent.toLowerCase();
          var match = words.every(function (word) {
            return text.indexOf(word) !== -1;
          });
          item.hidden = !match;
          if (match) {
            inGroup++;
          }
        });
        g.hidden = inGroup === 0;
        found += inGroup;
      });
      empty.hidden = found > 0;
      status.textContent = found === 1 ? '1 question found' : found + ' questions found';
    }

    if (search) {
      var timer = 0;
      search.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
          filter(search.value);
        }, 120);
      });
      search.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          filter(search.value);
          help.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
        }
      });
    }

    var hash = w.location.hash.replace('#', '');
    show(hash && $('#' + CSS.escape(hash), help) && hash.indexOf('topic-') === 0 ? hash : active);
  }

  function init() {
    initFilters();
    initModal();
    initHelp();
  }

  if (d.readyState === 'loading') {
    d.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
