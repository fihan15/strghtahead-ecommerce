@extends('layouts.app')
@section('content')
<main class="pt-90" style="padding-top: 0px;">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <h2 class="page-title">Orders</h2>
        <div class="row">
            <div class="col-lg-2">
                <ul class="account-nav">
                    <li><a href="{{route('user.index')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
                    <li><a href="{{ route('user.orders') }}" class="menu-link menu-link_us-s">Orders</a></li>
                    <li><a href="{{ route('user.account.details') }}" class="menu-link menu-link_us-s menu-link_active">Account Details</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="menu-link menu-link_us-s">Wishlist</a></li>
                    <li>
                        <form method="POST" action="{{route('logout')}}" id="logout-form">
                            @csrf
                            <a href="{{route('logout')}}" class="menu-link menu-link_us-s" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="col-lg-10">
                <div class="page-content my-account__edit">
                    <div class="my-account__edit-form">

                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        <form method="POST"
                            action="{{ route('user.account.update') }}"
                            name="account_edit_form"
                            class="needs-validation"
                            novalidate>
                            @csrf
                            @method('PUT')

                            <div class="row">

                                {{-- Name --}}
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text"
                                            class="form-control @error('name') is-invalid @enderror"
                                            name="name"
                                            value="{{ old('name', $users->name) }}"
                                            required>
                                        <label for="name">Name</label>
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Email (Readonly) --}}
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="email"
                                            class="form-control"
                                            name="email"
                                            value="{{ $users->email }}"
                                            readonly>
                                        <label for="email">Email Address</label>
                                    </div>
                                </div>

                                {{-- Mobile --}}
                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="text"
                                            class="form-control @error('mobile') is-invalid @enderror"
                                            name="mobile"
                                            value="{{ old('mobile', $users->mobile) }}"
                                            required>
                                        <label for="mobile">Mobile Number</label>
                                        @error('mobile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Alamat --}}
                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="text"
                                            class="form-control @error('alamat') is-invalid @enderror"
                                            name="alamat"
                                            value="{{ old('alamat', $users->alamat) }}"
                                            required>
                                        <label for="alamat">Alamat Lengkap</label>
                                        @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Cari Kelurahan / Kecamatan --}}
                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" id="keyword" name="keyword" onkeyup="cariDistrik(this.value)" placeholder="Cari Kelurahan / Kecamatan"
                                            required>
                                        <label for="keyword">Find Kelurahan / Kecamatan</label>
                                    </div>
                                </div>

                                {{-- Pilih Kelurahan/Kecamatan --}}
                                <div class="col-md-12 my-3">
                                    <select id="kode_distrik" name="kode_distrik"
                                        class="form-select form-control_gray @error('kode_distrik') is-invalid @enderror" required>
                                        <option value="{{ $users->kode_distrik }}">
                                            {{ $users->nama_distrik }}
                                        </option>
                                    </select>
                                    @error('kode_distrik')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <input type="hidden" id="nama_distrik" name="nama_distrik" value="{{ old('nama_distrik', $users->nama_distrik) }}">

                                {{-- Password Section --}}
                                <div class="col-md-12">
                                    <div class="my-3">
                                        <h5 class="text-uppercase mb-0">Password Change (Optional)</h5>
                                    </div>
                                </div>

                                {{-- New Password --}}
                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            name="password"
                                            placeholder="New Password">
                                        <label for="password">New Password</label>
                                        @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Confirm Password --}}
                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="password"
                                            class="form-control"
                                            name="password_confirmation"
                                            placeholder="Confirm Password">
                                        <label for="password_confirmation">Confirm Password</label>
                                    </div>
                                </div>

                                {{-- Submit --}}
                                <div class="col-md-12">
                                    <div class="my-3">
                                        <button type="submit" class="btn btn-primary">
                                            Save Changes
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">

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