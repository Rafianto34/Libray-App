<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Library App</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900" x-data="registerForm()">

    <!-- Register Screen -->
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-8 border border-gray-100 rounded-2xl shadow-xl">
            <div>
                <h2 class="mt-6 text-center text-4xl font-extrabold text-blue-600">Create an account</h2>
            </div>
            
            <form class="mt-8 space-y-6" @submit.prevent="register">
                <div class="rounded-md shadow-sm -space-y-px">
                    <div>
                        <label for="reg-name" class="sr-only">Full Name</label>
                        <input id="reg-name" x-model="registerName" name="name" type="text" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:z-10 sm:text-sm transition-all" :class="{'border-red-500': registerErrors.name}" placeholder="Full Name">
                        <template x-if="registerErrors.name">
                            <p class="text-xs text-red-600 mt-1" x-text="registerErrors.name[0]"></p>
                        </template>
                    </div>
                    <div>
                        <label for="reg-email" class="sr-only">Email address</label>
                        <input id="reg-email" x-model="registerEmail" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:z-10 sm:text-sm transition-all" :class="{'border-red-500': registerErrors.email}" placeholder="Email address">
                        <template x-if="registerErrors.email">
                            <p class="text-xs text-red-600 mt-1" x-text="registerErrors.email[0]"></p>
                        </template>
                    </div>
                    <div>
                        <label for="reg-password" class="sr-only">Password</label>
                        <input id="reg-password" x-model="registerPassword" name="password" type="password" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:z-10 sm:text-sm transition-all" :class="{'border-red-500': registerErrors.password}" placeholder="Password (Min 8 Chars)">
                        <template x-if="registerErrors.password">
                            <p class="text-xs text-red-600 mt-1" x-text="registerErrors.password[0]"></p>
                        </template>
                    </div>
                </div>

                <div x-show="registerError" class="text-red-500 text-sm text-center" x-text="registerError" style="display: none;"></div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-green-600 hover:bg-green-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 active:scale-95 transition-all">
                        Register
                    </button>
                    <p class="mt-2 text-center text-sm text-gray-600">
                        Already have an account? 
                        <a href="/login" class="font-medium text-blue-600 hover:text-blue-500">Log in</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('registerForm', () => ({
                registerName: '',
                registerEmail: '',
                registerPassword: '',
                registerError: '',
                registerErrors: {},

                init() {
                    const token = localStorage.getItem('token');
                    if (token) {
                        window.location.href = '/';
                    }
                },

                register() {
                    this.registerError = '';
                    this.registerErrors = {};
                    fetch('/api/register', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ name: this.registerName, email: this.registerEmail, password: this.registerPassword })
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            if (response.status === 422) {
                                this.registerErrors = data.errors || {};
                            }
                            throw new Error(data.message || 'Registration failed.');
                        }
                        return data;
                    })
                    .then(data => {
                        Swal.fire({
                            title: 'Registration Successful!',
                            text: 'You have been registered successfully.',
                            icon: 'success',
                            confirmButtonText: 'Login Now',
                            confirmButtonColor: '#2563eb', // blue-600
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '/login?registered=true';
                            }
                        });
                    })
                    .catch(err => {
                        this.registerError = err.message || 'Registration failed.';
                    });
                }
            }));
        });
    </script>
</body>
</html>
