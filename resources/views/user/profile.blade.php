@extends('layouts.dashboard')

@section('title', 'Profile')

@section('content')

    <div class="mb-10">
        <h2 class="font-heading text-3xl font-black text-brand-deep">Profile Settings</h2>
        <div class="mt-1 h-1 w-12 rounded-full bg-brand-vibrant"></div>
        <p class="mt-2 text-sm font-medium text-slate-500">Manage your account details and personalization</p>
    </div>

    @include('common.message')

    <div class="mt-2 grid grid-cols-1 gap-8 border-0 lg:grid-cols-3">
        <!-- Left Column: Profile Card -->
        <div class="lg:col-span-1">
            <div
                 class="relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-10 text-center shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-[0_20px_50px_rgba(30,58,138,0.04)] transition-all duration-500">
                <!-- Decorative Elements -->
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-brand-vibrant/5 blur-2xl"></div>
                <div class="absolute -left-8 -bottom-8 h-32 w-32 rounded-full bg-brand-accent/5 blur-2xl"></div>

                <div class="relative mx-auto mb-8 h-36 w-36">
                    <div class="absolute inset-0 rounded-[2rem] border-2 border-brand-vibrant/10 animate-pulse"></div>
                    @if (Auth::user()->profile_pic)
                        <img id="profilePreview"
                             src="data:image/jpeg;base64,{{ Auth::user()->profile_pic }}"
                             alt="Profile picture"
                             class="h-full w-full rounded-[2rem] border-4 border-white object-cover shadow-2xl relative z-10">
                    @else
                        <img id="profilePreview"
                             src="#"
                             alt="Profile picture"
                             class="hidden h-full w-full rounded-[2.5rem] border-4 border-white object-cover shadow-2xl relative z-10">
                        <div id="profilePlaceholder"
                             class="flex h-full w-full items-center justify-center rounded-[2.5rem] border-4 border-white bg-brand-vibrant/5 shadow-inner relative z-10">
                            <i data-lucide="user"
                               class="h-14 w-14 text-brand-vibrant/40"></i>
                        </div>
                    @endif
                    <div
                         class="absolute -bottom-2 -right-2 z-20 flex h-10 w-10 items-center justify-center rounded-2xl border-4 border-white bg-brand-accent text-white shadow-xl">
                        <i data-lucide="shield-check"
                           class="h-5 w-5"></i>
                    </div>
                </div>

                <h3 class="font-heading mb-1 text-2xl font-black text-brand-deep">{{ Auth::user()->name }}</h3>
                <p class="mb-6 text-sm font-semibold text-brand-vibrant/60">{{ Auth::user()->email }}</p>

                <div
                     class="inline-flex items-center gap-2 rounded-2xl border border-brand-vibrant/10 bg-brand-vibrant/5 px-4 py-2 font-bold text-brand-vibrant">
                    <i data-lucide="calendar"
                       class="h-4 w-4"></i>
                    <span class="text-[10px] uppercase tracking-widest">Since {{ Auth::user()->created_at->format('M Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Settings Form -->
        <div class="lg:col-span-2">
            <div
                 class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <div class="border-b border-slate-100 bg-slate-50/50 px-8 py-8">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-vibrant text-white shadow-lg shadow-brand-vibrant/20">
                            <i data-lucide="settings"
                               class="h-6 w-6"></i>
                        </div>
                        <div>
                            <h3 class="font-heading text-xl font-black text-brand-deep">Account Configuration</h3>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Security & Information</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('user.profile.update') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <!-- Profile Picture Upload -->
                        <div>
                            <label class="mb-3 block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-1">Update Profile Image</label>
                            <div class="flex items-center gap-4">
                                <label for="profile_pic"
                                       class="group relative flex w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 py-10 transition-all hover:border-brand-vibrant/40 hover:bg-brand-vibrant/5">
                                    <div id="uploadPlaceholder"
                                         class="flex flex-col items-center justify-center text-slate-400 group-hover:text-brand-vibrant">
                                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-sm transition-transform group-hover:scale-110">
                                            <i data-lucide="upload-cloud" class="h-8 w-8"></i>
                                        </div>
                                        <span class="text-xs font-black uppercase tracking-widest">Select Image File</span>
                                        <span class="mt-1 text-[10px] font-medium text-slate-400">JPEG, PNG, JPG (Max 2MB)</span>
                                    </div>
                                    <img id="uploadPreview"
                                         src="#"
                                         alt="Upload Preview"
                                         class="absolute inset-0 hidden h-full w-full object-cover">
                                    <div id="uploadOverlay"
                                         class="absolute inset-0 hidden items-center justify-center bg-brand-deep/80 opacity-0 transition-opacity group-hover:opacity-100 backdrop-blur-sm">
                                        <div class="flex flex-col items-center text-white">
                                            <i data-lucide="refresh-cw"
                                               class="mb-2 h-8 w-8 animate-spin-slow"></i>
                                            <span class="text-[10px] font-black uppercase tracking-widest">Replace Image</span>
                                        </div>
                                    </div>
                                    <input type="file"
                                           name="profile_pic"
                                           id="profile_pic"
                                           class="hidden"
                                           accept="image/*" />
                                </label>
                            </div>
                            @error('profile_pic')
                                <p class="mt-3 flex items-center gap-1.5 text-xs font-bold text-rose-500"><i data-lucide="alert-circle"
                                        class="h-4 w-4"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-6 border-0 md:grid-cols-2">
                            <!-- New Password -->
                            <div>
                                <label for="password"
                                       class="mb-3 block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-1">New Security Password</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-brand-vibrant transition-colors">
                                        <i data-lucide="lock"
                                           class="h-5 w-5"></i>
                                    </span>
                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm font-bold text-brand-deep transition-all focus:border-brand-vibrant focus:bg-white focus:ring-4 focus:ring-brand-vibrant/5 focus:outline-none placeholder:text-slate-300"
                                           placeholder="••••••••">
                                </div>
                                @error('password')
                                    <p class="mt-3 flex items-center gap-1.5 text-xs font-bold text-rose-500"><i data-lucide="alert-circle"
                                            class="h-4 w-4"></i> {{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation"
                                       class="mb-3 block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-1">Confirm New Password</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-brand-vibrant transition-colors">
                                        <i data-lucide="lock-keyhole"
                                           class="h-5 w-5"></i>
                                    </span>
                                    <input type="password"
                                           name="password_confirmation"
                                           id="password_confirmation"
                                           class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm font-bold text-brand-deep transition-all focus:border-brand-vibrant focus:bg-white focus:ring-4 focus:ring-brand-vibrant/5 focus:outline-none placeholder:text-slate-300"
                                           placeholder="••••••••">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end border-t border-slate-100 pt-8">
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-brand-vibrant px-8 py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl shadow-brand-vibrant/20 transition-all hover:bg-brand-deep active:scale-[0.98] sm:w-auto">
                            <i data-lucide="save"
                               class="h-5 w-5"></i>
                            Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('profile_pic').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('profilePreview');
                    const placeholder = document.getElementById('profilePlaceholder');
                    const uploadPreview = document.getElementById('uploadPreview');
                    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
                    const uploadOverlay = document.getElementById('uploadOverlay');

                    preview.src = e.target.result;
                    uploadPreview.src = e.target.result;

                    preview.classList.remove('hidden');
                    uploadPreview.classList.remove('hidden');

                    uploadOverlay.classList.remove('hidden');
                    uploadOverlay.classList.add('flex');

                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                    if (uploadPlaceholder) {
                        uploadPlaceholder.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
