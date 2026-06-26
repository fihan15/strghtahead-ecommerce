@extends('layouts.app')

@section('content')

<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="login-register container">
        <ul class="nav nav-tabs mb-5" id="login_register" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link nav-link_underscore active" id="register-tab" data-bs-toggle="tab"
                    href="#tab-item-register" role="tab" aria-controls="tab-item-register" aria-selected="true">Register</a>
            </li>
        </ul>
        <div class="tab-content pt-2" id="login_register_tab_content">
            <div class="tab-pane fade show active" id="tab-item-register" role="tabpanel" aria-labelledby="register-tab">
                <div class="register-form">
                    <form method="POST" action="{{ route('register') }}" name="register-form" class="needs-validation" novalidate="">
                        @csrf

                        {{-- Name --}}
                        <div class="form-floating mb-3">
                            <input class="form-control form-control_gray @error('name') is-invalid @enderror" name="name"
                                value="{{ old('name') }}" required="" autocomplete="name" autofocus="">
                            <label for="name">Name</label>
                            @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="pb-3"></div>

                        {{-- Email --}}
                        <div class="form-floating mb-3">
                            <input id="email" type="email" class="form-control form-control_gray @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required="" autocomplete="email">
                            <label for="email">Email address *</label>
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="pb-3"></div>

                        {{-- Mobile --}}
                        <div class="form-floating mb-3">
                            <input id="mobile" type="text" class="form-control form-control_gray @error('mobile') is-invalid @enderror"
                                name="mobile" value="{{ old('mobile') }}" required="" autocomplete="mobile">
                            <label for="mobile">Mobile *</label>
                            @error('mobile')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="pb-3"></div>

                        {{-- Alamat Lengkap --}}
                        <div class="form-floating mb-3">
                            <input id="alamat" type="text" class="form-control form-control_gray @error('alamat') is-invalid @enderror"
                                name="alamat" value="{{ old('alamat') }}" required="">
                            <label for="alamat">Alamat Lengkap *</label>
                            @error('alamat')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="pb-3"></div>

                        {{-- Cari Kelurahan/Kecamatan --}}
                        <div class="form-floating mb-3">
                            <input id="keyword" type="text"
                                class="form-control form-control_gray"
                                name="keyword"
                                onkeyup="cariDistrik(this.value)"
                                required>
                            <label for="keyword">Cari Kelurahan/Kecamatan *</label>
                        </div>

                        <div class="pb-3"></div>

                        {{-- Pilih Kelurahan/Kecamatan --}}
                        <div class="mb-3">
                            <select id="kode_distrik" name="kode_distrik"
                                class="form-select form-control_gray @error('kode_distrik') is-invalid @enderror" required>
                                <option value="">Pilih Kelurahan/Kecamatan</option>
                            </select>
                            @error('kode_distrik')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <input type="hidden" id="nama_distrik" name="nama_distrik" value="{{ old('nama_distrik') }}">

                        <div class="pb-3"></div>

                        {{-- Password --}}
                        <div class="form-floating mb-3">
                            <input id="password" type="password" class="form-control form-control_gray @error('password') is-invalid @enderror"
                                name="password" required="" autocomplete="new-password">
                            <label for="password">Password *</label>
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input id="password-confirm" type="password" class="form-control form-control_gray"
                                name="password_confirmation" required="" autocomplete="new-password">
                            <label for="password">Confirm Password *</label>
                        </div>

                        <div class="d-flex align-items-center mb-3 pb-2">
                            <p class="m-0">
                                Your personal data will be used to support your experience throughout this website,
                                to manage access to your account, and for other purposes described in our privacy policy.
                            </p>
                        </div>

                        <button class="btn btn-primary w-100 text-uppercase" type="submit">Register</button>

                        <div class="customer-option mt-4 text-center">
                            <span class="text-secondary">Have an account?</span>
                            <a href="{{ route('login') }}" class="btn-text js-show-register">Login to your Account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

{{-- Script AJAX pencarian distrik --}}
<script>
    function cariDistrik(keyword) {
        if (keyword.length < 3) return;
        fetch("{{ route('cari.distrik') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    keyword
                })
            })
            .then(res => res.json())
            .then(data => {
                const select = document.getElementById("kode_distrik");
                select.innerHTML = '<option value="">Pilih Kelurahan/Kecamatan</option>';
                data.forEach(item => {
                    const option = document.createElement("option");
                    option.value = item.id;
                    option.textContent = item.label;
                    select.appendChild(option);
                });
            });
    }

    document.getElementById('kode_distrik').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex].text;
        document.getElementById('nama_distrik').value = selected;
    });
</script>

@endsection