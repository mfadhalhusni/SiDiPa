/* SiDiPa - JavaScript vanilla, tanpa build step. */
(function () {
  'use strict';

  function token() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function tutupPesan(tombol) {
    var pesan = tombol.closest('.pesan');
    if (pesan) { pesan.remove(); }
  }

  function aturSidebar(terbuka) {
    var sidebar = document.querySelector('.sidebar');
    var pemicu = document.querySelector('[data-toggle-sidebar]');
    if (!sidebar) { return; }
    var mobile = window.matchMedia('(max-width: 1023px)').matches;
    var sebelumnyaTerbuka = document.body.classList.contains('sidebar-terbuka');
    var buka = mobile && terbuka;
    document.body.classList.toggle('sidebar-terbuka', buka);
    sidebar.inert = mobile && !buka;
    sidebar.setAttribute('aria-hidden', String(mobile && !buka));
    if (pemicu) { pemicu.setAttribute('aria-expanded', String(buka)); }
    if (mobile && buka) {
      var tautanPertama = sidebar.querySelector('a[href]');
      if (tautanPertama) { tautanPertama.focus(); }
    } else if (mobile && sebelumnyaTerbuka && pemicu) {
      pemicu.focus();
    }
  }

  function siapkanTabelResponsif() {
    document.querySelectorAll('table.tabel').forEach(function (tabel) {
      var kepala = Array.prototype.slice.call(tabel.querySelectorAll('thead th')).map(function (th) {
        return th.textContent.trim().replace(/\s+/g, ' ');
      });
      if (kepala.length > 1 && kepala.length <= 10) { tabel.setAttribute('data-mobile-cards', ''); }
      var isi = tabel.querySelector('tbody');
      if (!isi || !kepala.length) { return; }
      function beriLabel(baris) {
        var daftar = Array.prototype.slice.call(baris.querySelectorAll('tr'));
        if (baris.matches && baris.matches('tr')) { daftar.unshift(baris); }
        daftar.forEach(function (tr) {
          Array.prototype.forEach.call(tr.cells, function (sel, i) {
            if (!sel.hasAttribute('colspan') && !sel.dataset.label && kepala[i]) {
              sel.dataset.label = kepala[i];
            }
          });
        });
      }
      beriLabel(isi);
      if (window.MutationObserver) {
        new MutationObserver(function (mutasi) {
          mutasi.forEach(function (item) { item.addedNodes.forEach(function (node) { if (node.nodeType === 1) { beriLabel(node); } }); });
        }).observe(isi, { childList: true });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    if (window.matchMedia('(max-width: 1023px)').matches) { aturSidebar(false); }
    siapkanTabelResponsif();
  });
  window.addEventListener('resize', function () {
    aturSidebar(!window.matchMedia('(max-width: 1023px)').matches);
  });
  document.addEventListener('keydown', function (event) {
    if (!document.body.classList.contains('sidebar-terbuka')) { return; }
    if (event.key === 'Escape') { aturSidebar(false); return; }
    if (event.key === 'Tab') {
      var fokus = document.querySelectorAll('.sidebar a[href], .sidebar button:not([disabled])');
      if (!fokus.length) { return; }
      var pertama = fokus[0], terakhir = fokus[fokus.length - 1];
      if (event.shiftKey && document.activeElement === pertama) { event.preventDefault(); terakhir.focus(); }
      else if (!event.shiftKey && document.activeElement === terakhir) { event.preventDefault(); pertama.focus(); }
    }
  });

  document.addEventListener('click', function (event) {
    var pemicuGrup = event.target.closest('[data-toggle-menu-grup]');
    if (pemicuGrup) {
      var daftarGrup = document.getElementById(pemicuGrup.getAttribute('aria-controls'));
      if (daftarGrup) {
        var bukaGrup = pemicuGrup.getAttribute('aria-expanded') !== 'true';
        pemicuGrup.setAttribute('aria-expanded', String(bukaGrup));
        daftarGrup.hidden = !bukaGrup;
      }
      return;
    }
    if (event.target.closest('[data-toggle-sidebar]')) {
      aturSidebar(!document.body.classList.contains('sidebar-terbuka'));
      return;
    }
    if (event.target.closest('[data-tutup-sidebar]')) { aturSidebar(false); return; }
    var tutup = event.target.closest('[data-tutup-pesan]');
    if (tutup) { tutupPesan(tutup); }
    var cetak = event.target.closest('[data-cetak]');
    if (cetak) { window.print(); }
  });

  /* Konfirmasi tindakan yang mengubah data. */
  document.addEventListener('submit', function (event) {
    var form = event.target;
    var pengirim = event.submitter || null;
    var teksKonfirmasi = form.dataset.konfirmasi || (pengirim ? pengirim.dataset.konfirmasi : '');
    if (teksKonfirmasi && !window.confirm(teksKonfirmasi)) {
      event.preventDefault();
      return;
    }
    /* Form AJAX / saran otomatis mengelola tombolnya sendiri agar bisa
       dipakai berulang tanpa jeda 8 detik. Konfirmasi di atas TETAP jalan. */
    var lewati = !!(form.dataset && form.dataset.lewatiMuat === '1');
    if (!lewati) {
      var tombol = pengirim || form.querySelector('[type="submit"]');
      if (tombol && !tombol.disabled) {
        tombol.dataset.teksAsli = tombol.innerHTML;
        tombol.disabled = true;
        tombol.classList.add('ditekan');
        tombol.innerHTML = 'Memproses...';
        window.setTimeout(function () {
          if (tombol.disabled) {
            tombol.disabled = false;
            tombol.classList.remove('ditekan');
            tombol.innerHTML = tombol.dataset.teksAsli || 'Simpan';
          }
        }, 8000);
      }
      var muat = form.querySelector('.status-memuat');
      if (muat) { muat.classList.add('tampil'); }
    }
  });

  /* Keterangan wajib untuk kejadian tingkat sedang / berat. */
  document.addEventListener('change', function (event) {
    if (!event.target.matches('[data-katalog]')) { return; }
    var pilihan = event.target.options[event.target.selectedIndex];
    var tingkat = pilihan ? (pilihan.dataset.tingkat || '') : '';
    var keterangan = document.querySelector('[data-keterangan]');
    if (!keterangan) { return; }
    var wajib = (tingkat === 'sedang' || tingkat === 'berat');
    keterangan.required = wajib;
    var bantuan = document.querySelector('[data-bantuan-keterangan]');
    if (bantuan) {
      bantuan.textContent = wajib
        ? 'Wajib diisi untuk kejadian tingkat ' + tingkat + '.'
        : 'Opsional, isi bila perlu keterangan tambahan.';
    }
  });

  /* Saring baris tabel secara lokal. */
  document.querySelectorAll('[data-saring-tabel]').forEach(function (input) {
    input.addEventListener('input', function () {
      var target = document.querySelectorAll(input.dataset.saringTabel);
      if (!target.length) { return; }
      var kunci = input.value.trim().toLowerCase();
      target.forEach(function (tabel) {
        tabel.querySelectorAll('tbody tr').forEach(function (baris) {
          baris.style.display = baris.textContent.toLowerCase().indexOf(kunci) !== -1 ? '' : 'none';
        });
      });
    });
  });

  /* Pembantu fetch dengan token CSRF untuk endpoint JSON. */
  window.SiDiPa = {
    token: token,
    post: function (url, data) {
      var body = new URLSearchParams(data || {});
      body.set('csrf_token', token());
      return fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-CSRF-Token': token(),
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        body: body.toString()
      }).then(function (res) { return res.json(); });
    },
    get: function (url, data) {
      var params = new URLSearchParams(data || {});
      params.set('csrf_token', token());
      return fetch(url + (url.indexOf('?') === -1 ? '?' : '&') + params.toString(), {
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'X-CSRF-Token': token() }
      }).then(function (res) { return res.json(); });
    }
  };
}());
