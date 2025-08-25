@php $addr = $outlet->address ?? []; @endphp
<div style="display:grid; grid-template-columns: repeat(12, 1fr); gap:12px;">
  <div style="grid-column: span 3;">
    <label class="small">Code (eindeutig)</label>
    <input type="text" name="code" value="{{ old('code', $outlet->code) }}" required
           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
  </div>
  <div style="grid-column: span 9;">
    <label class="small">Name</label>
    <input type="text" name="name" value="{{ old('name', $outlet->name) }}" required
           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
  </div>

  <div style="grid-column: span 6;">
    <label class="small">Straße</label>
    <input type="text" name="address[street]" value="{{ old('address.street', $addr['street'] ?? '') }}"
           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
  </div>
  <div style="grid-column: span 2;">
    <label class="small">PLZ</label>
    <input type="text" name="address[zip]" value="{{ old('address.zip', $addr['zip'] ?? '') }}"
           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
  </div>
  <div style="grid-column: span 3;">
    <label class="small">Stadt</label>
    <input type="text" name="address[city]" value="{{ old('address.city', $addr['city'] ?? '') }}"
           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
  </div>
  <div style="grid-column: span 1;">
    <label class="small">Land</label>
    <input type="text" name="address[country]" maxlength="2" placeholder="DE"
           value="{{ old('address.country', $addr['country'] ?? '') }}"
           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
  </div>

  <div style="grid-column: span 12; display:flex; align-items:center; gap:8px; margin-top:6px;">
    <input type="checkbox" name="active" value="1" {{ old('active', $outlet->active) ? 'checked' : '' }} id="active">
    <label for="active">Aktiv</label>
  </div>
</div>
