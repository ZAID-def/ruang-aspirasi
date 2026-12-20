<label class="fld"><span>Nama subkategori</span><input name="nama" value="{{ $s->nama ?? '' }}" required></label>
<label class="fld"><span>Unit default</span><select name="unit_default_id">@foreach(\App\Models\Unit::orderBy('id')->get() as $u)<option value="{{ $u->id }}" @selected(($s->unit_default_id ?? null) === $u->id)>{{ $u->nama }}</option>@endforeach</select></label>
<label class="fld"><span>Urgensi default</span><select name="urgensi_default">@foreach(['Tinggi','Sedang','Rendah'] as $g)<option @selected(($s->urgensi_default ?? 'Sedang') === $g)>{{ $g }}</option>@endforeach</select></label>
<label class="chk"><input type="checkbox" name="keselamatan" value="1" @checked($s->keselamatan ?? false)> Keselamatan (urgensi otomatis Tinggi)</label>
<label class="chk"><input type="checkbox" name="sensitif" value="1" @checked($s->sensitif ?? false)> Sensitif (hanya Pimpinan)</label>
