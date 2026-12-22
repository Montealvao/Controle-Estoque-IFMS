@if(session('success'))
  <div class="alert alert-success d-flex align-items-center gap-2" role="status"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
@endif
@if($errors->any() && !$errors->has('email') && !$errors->has('password'))
  <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> Verifique os campos destacados abaixo.</div>
@endif
