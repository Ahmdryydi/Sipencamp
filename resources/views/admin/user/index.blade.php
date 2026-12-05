@extends('layouts.app')

@section('content')

    <!-- CDN Tailwind, Alpine.js, & SweetAlert2 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Main Wrapper Alpine.js -->
    <div x-data="{ 
        searchQuery: '',
        filterLevel: '',
        openCreate: false, 
        openEdit: false, 
        openDetail: false,

        // State Detail
        detailName: '',
        detailUsername: '',
        detailEmail: '',
        detailLevel: '',
        detailNoHp: '',
        detailAlamat: '',
        detailJoined: '',

        // State Edit
        editId: null, 
        editName: '', 
        editUsername: '',
        editEmail: '',
        editLevel: 'customer',
        editNoHp: '',
        editAlamat: ''
    }">

        <!-- Page Header -->
        <div class="page-header flex flex-wrap justify-between items-center gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Akun Pengguna</h1>
                <p class="text-gray-500 text-sm">Tambah dan kelola akun Administrator maupun Pelanggan SipenCamp.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <div class="font-bold mb-1">Terjadi kesalahan input:</div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Table Container Card -->
        <div class="table-card-custom bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header Controls -->
            <div class="table-header-control flex flex-wrap justify-between items-center gap-3 p-4 border-b">
                <!-- Search bar -->
                <div class="relative w-full sm:w-80">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" x-model="searchQuery"
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                        placeholder="Cari Nama, Username, Email, atau No HP...">
                </div>

                <!-- Filter Role & Tombol Tambah -->
                <div class="flex items-center gap-2">
                    <select x-model="filterLevel"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">Semua Role</option>
                        <option value="admin">Administrator</option>
                        <option value="customer">Pelanggan</option>
                    </select>

                    <button @click="openCreate = true" type="button"
                        class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 active:scale-95 transition-all shadow-sm cursor-pointer inline-flex items-center gap-2">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>Tambah Pengguna</span>
                    </button>
                </div>
            </div>

            <!-- Responsive Table Wrapper -->
            <div class="table-responsive overflow-x-auto">
                <table class="table-custom w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider border-b">
                            <th class="px-4 py-3 w-10 text-center">No</th>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Username &amp; Email</th>
                            <th class="px-4 py-3">No. HP / WhatsApp</th>
                            <th class="px-4 py-3 text-center">Role / Level</th>
                            <th class="px-4 py-3 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($users as $index => $u)
                            @php
                                $searchKey = strtolower(($u->name ?? '') . ' ' . ($u->username ?? '') . ' ' . ($u->email ?? '') . ' ' . ($u->no_hp ?? ''));
                                $alamatClean = str_replace(["\r\n", "\r", "\n"], ' ', $u->alamat ?? '');
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition"
                                x-show="(searchQuery === '' || '{{ addslashes($searchKey) }}'.includes(searchQuery.toLowerCase())) && (filterLevel === '' || filterLevel === '{{ $u->level }}')">
                                <!-- Nomor Urut -->
                                <td class="text-center px-4 py-3 text-gray-500">{{ $index + 1 }}</td>

                                <!-- Nama & Avatar Inisial -->
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-xs uppercase
                                            {{ $u->level === 'admin' ? 'bg-emerald-700 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ strtoupper(substr($u->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800">{{ $u->name }}</div>
                                            <div class="text-xs text-gray-400 truncate max-w-[200px]">{{ $u->alamat ?: 'Alamat belum diisi' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Username & Email -->
                                <td class="px-4 py-3">
                                    <div class="font-mono text-xs text-gray-700 font-semibold">{{ '@' . $u->username }}</div>
                                    <div class="text-xs text-gray-500">{{ $u->email }}</div>
                                </td>

                                <!-- No HP -->
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">
                                    {{ $u->no_hp ?: '-' }}
                                </td>

                                <!-- Role -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if($u->level === 'admin')
                                        <span class="px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-100 rounded-full">
                                            Admin
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">
                                            Pelanggan
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-1">
                                        <!-- Detail -->
                                        <button type="button"
                                            class="p-1.5 text-gray-600 hover:text-emerald-600 hover:bg-gray-100 rounded-lg transition"
                                            title="Detail Pengguna" @click='
                                                openDetail = true;
                                                detailName = @json($u->name);
                                                detailUsername = @json($u->username);
                                                detailEmail = @json($u->email);
                                                detailLevel = "{{ $u->level === "admin" ? "Administrator" : "Pelanggan" }}";
                                                detailNoHp = @json($u->no_hp ?: "-");
                                                detailAlamat = @json($alamatClean ?: "-");
                                                detailJoined = "{{ $u->created_at ? $u->created_at->format("d M Y") : "-" }}";
                                            '>
                                            <i class="bi bi-eye text-lg"></i>
                                        </button>

                                        <!-- Edit -->
                                        <button type="button"
                                            class="p-1.5 text-gray-600 hover:text-amber-600 hover:bg-gray-100 rounded-lg transition"
                                            title="Edit Pengguna" @click='
                                                openEdit = true;
                                                editId = "{{ $u->id }}";
                                                editName = @json($u->name);
                                                editUsername = @json($u->username);
                                                editEmail = @json($u->email);
                                                editLevel = "{{ $u->level }}";
                                                editNoHp = @json($u->no_hp ?? "");
                                                editAlamat = @json($alamatClean);
                                            '>
                                            <i class="bi bi-pencil text-lg"></i>
                                        </button>

                                        <!-- Hapus -->
                                        <form id="form-delete-{{ $u->id }}"
                                            action="{{ route('user.destroy', $u->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="konfirmasiHapus('{{ $u->id }}')"
                                                class="p-1.5 text-gray-600 hover:text-rose-600 hover:bg-gray-100 rounded-lg transition"
                                                title="Hapus Pengguna">
                                                <i class="bi bi-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Info -->
            <div class="table-footer-control flex justify-between items-center p-4 border-t bg-gray-50/40">
                <span class="text-gray-500 text-xs">
                    Total {{ $users->count() }} akun ({{ $users->where('level', 'admin')->count() }} Admin, {{ $users->where('level', 'customer')->count() }} Pelanggan)
                </span>
            </div>
        </div>

        <!-- MODAL DETAIL PENGGUNA -->
        <div x-show="openDetail" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openDetail = false" class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 transform transition-all">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Detail Akun Pengguna</h3>
                <div class="space-y-3 text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase">Nama Lengkap</label>
                            <p class="font-semibold text-gray-800" x-text="detailName"></p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase">Role</label>
                            <p class="font-semibold text-emerald-700" x-text="detailLevel"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase">Username</label>
                            <p class="font-mono text-gray-800" x-text="'@' + detailUsername"></p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-500 uppercase">No. HP / WA</label>
                            <p class="text-gray-800" x-text="detailNoHp"></p>
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase">Email</label>
                        <p class="text-gray-800" x-text="detailEmail"></p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase">Alamat</label>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-200 mt-1" x-text="detailAlamat"></p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase">Terdaftar Sejak</label>
                        <p class="text-gray-600" x-text="detailJoined"></p>
                    </div>
                </div>
                <div class="flex justify-end mt-6">
                    <button type="button" @click="openDetail = false"
                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH PENGGUNA -->
        <div x-show="openCreate" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openCreate = false" class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6 transform transition-all max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Tambah Pengguna Baru</h3>
                    <button type="button" @click="openCreate = false" class="text-gray-400 hover:text-gray-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form action="{{ route('user.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4 text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" required placeholder="Misal: Budi Santoso"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Username</label>
                                <input type="text" name="username" required placeholder="budisantoso"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" required placeholder="budi@gmail.com"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Role / Hak Akses</label>
                                <select name="level" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                                    <option value="customer">Pelanggan (Penyewa)</option>
                                    <option value="admin">Administrator (Staff Basecamp)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Password</label>
                                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" placeholder="0812xxxxxxxx"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="alamat" rows="2" placeholder="Alamat domisili pengguna..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6 pt-3 border-t">
                        <button type="button" @click="openCreate = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition cursor-pointer">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition cursor-pointer">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT PENGGUNA -->
        <div x-show="openEdit" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
            <div @click.away="openEdit = false" class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6 transform transition-all max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Edit Data Pengguna</h3>
                    <button type="button" @click="openEdit = false" class="text-gray-400 hover:text-gray-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form :action="'/user/' + editId" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4 text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" x-model="editName" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Username</label>
                                <input type="text" name="username" x-model="editUsername" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" x-model="editEmail" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Role / Hak Akses</label>
                                <select name="level" x-model="editLevel" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                                    <option value="customer">Pelanggan (Penyewa)</option>
                                    <option value="admin">Administrator (Staff Basecamp)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Password Baru (Opsional)</label>
                                <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak diubah"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" x-model="editNoHp"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="alamat" x-model="editAlamat" rows="2"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6 pt-3 border-t">
                        <button type="button" @click="openEdit = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition cursor-pointer">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition cursor-pointer">Update Akun</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- SCRIPT SWEETALERT2 TOAST & KONFIRMASI -->
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if(session('update'))
            Toast.fire({
                icon: 'warning',
                title: "{{ session('update') }}"
            });
        @endif

        @if(session('delete'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('delete') }}"
            });
        @endif

        function konfirmasiHapus(id) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Yakin ingin menghapus akun pengguna ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-' + id).submit();
                }
            });
        }
    </script>

@endsection