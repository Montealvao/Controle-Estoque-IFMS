@props(['name', 'label', 'type' => 'text', 'value' => null, 'req' => true, 'ajuda' => null])
<div class="mb-3">
  <label class="form-label" for="f_{{ $name }}">{{ $label }}@if($req) <span class="text-danger">*</span>@endif</label>
  <input type="{{ $type }}" name="{{ $name }}" id="f_{{ $name }}"
    class="form-control @error($name) is-invalid @enderror"
    value="{{ old($name, $value) }}" @required($req) {{ $attributes }}>
  @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
  @if($ajuda)<div class="form-text">{{ $ajuda }}</div>@endif
</div>
