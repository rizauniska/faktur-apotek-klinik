function tambahHari(tanggal, hari) {
  const result = new Date(tanggal);
  result.setDate(result.getDate() + Number(hari));
  return result.toISOString().split('T')[0];
}
function hitungJatuhTempo() {
  const tanggalFaktur = document.getElementById('tanggal_faktur');
  const tanggalJatuhTempo = document.getElementById('tanggal_jatuh_tempo');
  if (!tanggalFaktur || !tanggalJatuhTempo || !tanggalFaktur.value) return;
  const tempoSelect = document.getElementById('tempo_hari');
  const tempoEdit = document.getElementById('tempo_hari_edit');
  const customTempo = document.getElementById('custom_tempo');
  let hari = 0;
  if (tempoSelect) hari = tempoSelect.value === 'custom' ? customTempo.value : tempoSelect.value;
  if (tempoEdit) hari = tempoEdit.value;
  if (!hari || Number(hari) <= 0) { tanggalJatuhTempo.value = ''; return; }
  tanggalJatuhTempo.value = tambahHari(tanggalFaktur.value, hari);
}
document.addEventListener('DOMContentLoaded', function () {
  const tanggalFaktur = document.getElementById('tanggal_faktur');
  const tempoSelect = document.getElementById('tempo_hari');
  const tempoEdit = document.getElementById('tempo_hari_edit');
  const customTempo = document.getElementById('custom_tempo');
  const customWrap = document.getElementById('custom_tempo_wrap');
  const pbfSelect = document.getElementById('pbf_id');
  if (tanggalFaktur) tanggalFaktur.addEventListener('change', hitungJatuhTempo);
  if (tempoSelect) tempoSelect.addEventListener('change', function () { if (customWrap) customWrap.style.display = this.value === 'custom' ? 'block' : 'none'; hitungJatuhTempo(); });
  if (tempoEdit) tempoEdit.addEventListener('input', hitungJatuhTempo);
  if (customTempo) customTempo.addEventListener('input', hitungJatuhTempo);
  if (pbfSelect && tempoSelect) pbfSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const defaultTempo = selected ? selected.getAttribute('data-tempo') : '';
    if (defaultTempo) {
      if (['21','30','45'].includes(defaultTempo)) { tempoSelect.value = defaultTempo; if (customWrap) customWrap.style.display = 'none'; }
      else { tempoSelect.value = 'custom'; if (customWrap) customWrap.style.display = 'block'; if (customTempo) customTempo.value = defaultTempo; }
      hitungJatuhTempo();
    }
  });
});
