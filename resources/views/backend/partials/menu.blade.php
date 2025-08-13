@php
    use App\Models\Periodic;
    $request = request();
    $periodics = Periodic::all();
    $user = auth()->user();
@endphp
@if( $request->get('periodic') || $request->path() !== 'periodics/new' )
<div id="sidebar">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="index.html"><img src="{{ asset('backend/assets/compiled/svg/logo.svg') }}" alt="Logo"
                            srcset=""></a>
                </div>
                <div class="theme-toggle d-flex gap-2  align-items-center mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        aria-hidden="true" role="img" class="iconify iconify--system-uicons" width="20"
                        height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                        <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                opacity=".3"></path>
                            <g transform="translate(-210 -1)">
                                <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                <circle cx="220.5" cy="11.5" r="4"></circle>
                                <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2">
                                </path>
                            </g>
                        </g>
                    </svg>
                    <div class="form-check form-switch fs-6">
                        <input class="form-check-input  me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                        <label class="form-check-label"></label>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        aria-hidden="true" role="img" class="iconify iconify--mdi" width="20" height="20"
                        preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                        </path>
                    </svg>
                </div>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">
                    <div>
                        <label class="form-label d-flex justify-content-between">
                            <span>Tahun ajaran</span>
                            @if( in_array($user->role, [ 'admin' ]) )
                            <a href="/periodics/new" class="text-decoration-underline">Tutup</a>
                            @endif
                        </label>
                        @if( in_array($user->role, [ 'admin' ]) )
                        <select class="form-select" name="periodic" autocomplete="off">
                            @foreach( $periodics as $periodic )
                            <option value="{{ $periodic->id }}"{{ $request->cookie('periodic') == $periodic->id ? ' selected' : '' }}>{{ $periodic->readable() }}</option>
                            @endforeach
                        </select>
                        @else
                        <span>{{ Periodic::current()->readable() }}</span>
                        @endif
                    </div>
                </li>

                <li class="sidebar-item {{ request()->routeIs('home') ? 'active' : '' }} ">
                    <a href="/home" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if(auth()->user()->role == "admin" || auth()->user()->role == "siswa" || auth()->user()->role == "guru")
                    <li class="sidebar-item {{ request()->routeIs('pengumuman') ? 'active' : '' }} ">
                        <a href="/pengumuman" class='sidebar-link'>
                            <i class="bi bi-megaphone-fill"></i>
                            <span>Pengumuman</span>
                        </a>
                    </li>
                @endif


                <li class="sidebar-item {{ request()->routeIs('profile') ? 'active' : '' }} ">
                    <a href="/profile" class='sidebar-link'>
                     <i class="bi bi-person-badge-fill"></i>
                        <span>Profile</span>
                    </a>
                </li>
               {{--  @if( auth()->user()->role == 'admin' )
                    <li class="sidebar-item {{ request()->routeIs('users') ? 'active' : '' }} ">
                        <a href="/users" class='sidebar-link'>
                        <i class="bi bi-person-badge-fill"></i>
                            <span>Management Users</span>
                        </a>
                    </li>
                @endif --}}

                @if (auth()->user()->role === 'siswa')
                <li class="sidebar-item {{ request()->routeIs('materi.index') ? 'active' : '' }}">
                    <a href="{{ route('materi.index') }}" class='sidebar-link'>
                        <i class="bi bi-journal-bookmark-fill"></i> {{-- Ikon buku/jurnal untuk Materi --}}
                        <span>Materi</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('tasks') ? 'active' : '' }}">
                    <a href="{{ route('tasks') }}" class='sidebar-link'>
                        <i class="bi bi-journal-bookmark-fill"></i> {{-- Ikon buku/jurnal untuk Materi --}}
                        <span>Tugas</span>
                    </a>
                </li>
                @endif

                {{-- @if (auth()->user()->role == 'siswa')
                    <li class="sidebar-item {{ request()->routeIs('soal.index') ? 'active' : '' }} "
                        style="margin-left: 5px">
                    </li>
                     <li class="sidebar-item {{ request()->routeIs('materi.index') ? 'active' : '' }}">
                        <a href="{{ route('materi.index') }}" class="submenu-link">Materi</a>
                    </li>
                @endif --}}
                @if( auth()->user()->role == 'admin' )
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-stack"></i>
                            <span>Master Data</span>
                        </a>
                        <ul class="submenu ">
                            {{--<li class="submenu-item {{ request()->routeIs('jenjang.index') ? 'active' : '' }} ">
                                <a href="{{ route('jenjang.index') }}" class="submenu-link">Jenjang</a>
                            </li>--}}
                            <li class="submenu-item {{ request()->routeIs('jurusan.index') ? 'active' : '' }} ">
                                <a href="{{ route('jurusan.index') }}" class="submenu-link">Jurusan</a>
                            </li>
                            {{-- <li class="submenu-item {{ request()->routeIs('tahun_ajaran.index') ? 'active' : '' }}">
                                <a href="{{ route('tahunajaran.index') }}" class="submenu-link">Tahun Ajaran</a>
                            </li> --}}
                            <li class="submenu-item {{ request()->routeIs('mapel.index') ? 'active' : '' }} ">
                                <a href="{{ route('mapel.index') }}" class="submenu-link">Mata Pelajaran</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('kelas_admin.index') ? 'active' : '' }} ">
                                <a href="{{ route('kelas_admin.index') }}" class="submenu-link">Kelas</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('guru.index') ? 'active' : '' }} ">
                                <a href="{{ route('guru.index') }}" class="submenu-link">Guru</a>
                            </li>
                            {{--<li class="submenu-item {{ request()->routeIs('e_learning.index') ? 'active' : '' }} ">
                                <a href="{{ route('e_learning.index') }}" class="submenu-link">E Learning</a>
                            </li>--}}
                            {{--<li class="submenu-item {{ request()->routeIs('soal.index') ? 'active' : '' }} ">
                                <a href="{{ route('soal.index') }}" class="submenu-link">Soal</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('jawaban.index') ? 'active' : '' }} ">
                                <a href="{{ route('jawaban.index') }}" class="submenu-link">Jawaban</a>
                            </li>--}}
                            <li class="submenu-item {{ request()->routeIs('quizzes') || request()->routeIs('question') ? 'active' : '' }} ">
                                <a href="{{ route('quizzes') }}" class="submenu-link">Bank Soal</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('exams') }}">
                                <a href="{{ route('exams') }}" class="submenu-link">Kuis</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('siswa.index') ? 'active' : '' }} ">
                                <a href="{{ route('siswa.index') }}" class="submenu-link">Siswa</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('periodics') ? 'active' : '' }} ">
                                <a href="{{ route('periodics') }}" class="submenu-link">Tahun Ajaran</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('nilai.index') ? 'active' : '' }} ">
                                <a href="{{ route('nilai.index') }}" class="submenu-link">Nilai</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('raports.index') ? 'active' : '' }} ">
                                <a href="{{ route('raports.index') }}" class="submenu-link">Raport</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('absensi-guru.index') ? 'active' : '' }} ">
                                <a href="{{ route('absensi-guru.index') }}" class="submenu-link">Absensi Guru</a>
                            </li>
                            {{--
                            <li class="submenu-item {{ request()->routeIs('absensi_siswa.index') ? 'active' : '' }} ">
                                <a href="{{ route('absensi_siswa.index') }}" class="submenu-link">Absensi Siswa</a>
                            </li>
                            --}}
                        </ul>
                    </li>
                @endauth
                @if (auth()->user()->role == 'admin' || auth()->user()->role == 'guru')
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-person-badge"></i>
                            <span>Management Guru</span>
                        </a>
                        <ul class="submenu ">
                            {{-- <li
                                class="submenu-item {{ request()->routeIs('tahun_ajaran.index') ? 'active' : '' }}">
                                <a href="{{ route('tahunajaran.index') }}" class="submenu-link">Tahun Ajaran</a>/
                            </li> --}}
                            <li class="submenu-item {{ request()->routeIs('mapel.index') ? 'active' : '' }} ">
                                <a href="{{ route('mapel.index') }}" class="submenu-link">Mata Pelajaran</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('materi.index') ? 'active' : '' }} ">
                                <a href="{{ route('materi.index') }}" class="submenu-link">Materi</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('tugase.index') ? 'active' : '' }} ">
                                <a href="{{ route('tugase.index') }}" class="submenu-link">Tugas</a>
                            </li>
                            <li
                                class="submenu-item {{ request()->routeIs('kelas_admin.index') ? 'active' : '' }} ">
                                <a href="{{ route('kelas_admin.index') }}" class="submenu-link">Kelas</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('guru.index') ? 'active' : '' }} ">
                                <a href="{{ route('guru.index') }}" class="submenu-link">Guru</a>
                            </li>

                            <li class="submenu-item {{ request()->routeIs('nilai.index') ? 'active' : '' }} ">
                                <a href="{{ route('nilai.index') }}" class="submenu-link">Nilai</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('raports.index') ? 'active' : '' }} ">
                                <a href="{{ route('raports.index') }}" class="submenu-link">Raport</a>
                            </li>

                            <li
                                class="submenu-item {{ request()->routeIs('absensi_siswa.index') ? 'active' : '' }} ">
                                <a href="{{ route('absensi_siswa.index') }}" class="submenu-link">Absensi
                                    Siswa</a>
                            </li>
                        </ul>
                    </li>
                @endauth
                @if (auth()->user()->role == 'admin' || auth()->user()->role == '')
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-people"></i>
                            <span>Management Siswa</span>
                        </a>
                        <ul class="submenu ">
                            <li class="submenu-item {{ request()->routeIs('siswa.index') ? 'active' : '' }} ">
                                <a href="{{ route('siswa.index') }}" class="submenu-link">Siswa</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-journal-bookmark"></i>
                            <span>Management Mata Pelajaran</span>
                        </a>
                        <ul class="submenu ">
                            <li class="submenu-item {{ request()->routeIs('mapel.index') ? 'active' : '' }} ">
                                <a href="{{ route('mapel.index') }}" class="submenu-link">Mata Pelajaran</a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-calendar-range"></i>
                            <span>Management Periode</span>
                        </a>
                        <ul class="submenu ">
                            <li
                                class="submenu-item {{ request()->routeIs('periode.index') ? 'active' : '' }} ">
                                <a href="{{ route('periode.index') }}" class="submenu-link">Periode
                                    Pelajaran</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-clipboard-data"></i>
                            <span>Laporan Absensi</span>
                        </a>
                        <ul class="submenu ">
                            <li
                                class="submenu-item {{ request()->routeIs('absensi_siswa.index') ? 'active' : '' }} ">
                                <a href="{{ route('absensi_siswa.index') }}" class="submenu-link">Absensi
                                    Siswa</a>
                            </li>
                        </ul>
                    </li>
                @endauth
                {{-- <li class="sidebar-title">Pages</li>

                    <li class="sidebar-item  ">
                        <a href="application-email.html" class='sidebar-link'>
                            <i class="bi bi-envelope-fill"></i>
                            <span>Email Application</span>
                        </a>
                    </li>

                    <li class="sidebar-item  ">
                        <a href="application-chat.html" class='sidebar-link'>
                            <i class="bi bi-chat-dots-fill"></i>
                            <span>Chat Application</span>
                        </a>
                    </li>

                    <li class="sidebar-item  ">
                        <a href="application-gallery.html" class='sidebar-link'>
                            <i class="bi bi-image-fill"></i>
                            <span>Photo Gallery</span>
                        </a>
                    </li> --}}
                {{-- <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-person-badge-fill"></i>
                            <span>Authentication</span>
                        </a>

                        <ul class="submenu ">

                            <li class="submenu-item  ">
                                <a href="auth-login.html" class="submenu-link">Login</a>

                            </li>

                            <li class="submenu-item  ">
                                <a href="auth-register.html" class="submenu-link">Register</a>

                            </li>

                            <li class="submenu-item  ">
                                <a href="auth-forgot-password.html" class="submenu-link">Forgot Password</a>

                            </li>

                        </ul>


                    </li> --}}

</ul>
</div>
</div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('select[name=periodic]').change(function() {
            const value = $('select[name=periodic]').find(":selected").val();
            // alert(value);
            $.ajax({
                url: "/periodics",
                type: "put",
                data: `_token={{ csrf_token() }}&periodic_id=${value}`,
                success: function( response ) {
                    window.location.reload();
                },
                error: function( response, status, xhr ) {

                },
            })
        });
    });
</script>
@endif
