<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library App</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900" x-data="loginForm()">

    <!-- Login Screen -->
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-8 border border-gray-100 rounded-2xl shadow-xl">
            <div>
                <h2 class="mt-6 text-center text-4xl font-extrabold text-blue-600">Library App</h2>
                <p class="mt-2 text-center text-sm text-gray-500 italic">"Books are windows to the world"</p>
                
                <div x-show="showSuccess" x-transition class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center text-sm font-medium">
                    Registration successful! Please log in to continue.
                </div>
            </div>
            
            <form class="mt-8 space-y-6" @submit.prevent="login">
                <div class="rounded-md shadow-sm -space-y-px">
                    <div>
                        <label for="email-address" class="sr-only">Email address</label>
                        <input id="email-address" x-model="loginEmail" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:z-10 sm:text-sm transition-all" :class="{'border-red-500': loginErrors.email}" placeholder="Email address">
                        <template x-if="loginErrors.email">
                            <p class="text-xs text-red-600 mt-1" x-text="loginErrors.email[0]"></p>
                        </template>
                    </div>
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" x-model="loginPassword" name="password" type="password" autocomplete="current-password" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:z-10 sm:text-sm transition-all" :class="{'border-red-500': loginErrors.password}" placeholder="Password">
                        <template x-if="loginErrors.password">
                            <p class="text-xs text-red-600 mt-1" x-text="loginErrors.password[0]"></p>
                        </template>
                    </div>
                </div>

                <div x-show="loginError" class="text-red-500 text-sm text-center" x-text="loginError" style="display: none;"></div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 active:scale-95 transition-all">
                        Login
                    </button>
                    <p class="mt-2 text-center text-sm text-gray-600">
                        Don't have an account? 
                        <a href="/register" class="font-medium text-blue-600 hover:text-blue-500">Register</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('loginForm', () => ({
                loginEmail: '',
                loginPassword: '',
                loginError: '',
                loginErrors: {},
                showSuccess: false,

                init() {
                    const token = localStorage.getItem('token');
                    if (token) {
                        window.location.href = '/';
                        return;
                    }
                    
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.get('registered')) {
                        this.showSuccess = true;
                    }
                },

                login() {
                    this.loginError = '';
                    this.loginErrors = {};
                    fetch('/api/login', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ email: this.loginEmail, password: this.loginPassword })
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            if (response.status === 422) {
                                this.loginErrors = data.errors || {};
                            }
                            throw new Error(data.message || 'Login failed.');
                        }
                        return data;
                    })
                    .then(data => {
                        localStorage.setItem('token', data.data.access_token);
                        window.location.href = '/';
                    })
                    .catch(err => {
                        this.loginError = err.message || 'Login failed.';
                    });
                }
            }));
        });
    </script>
</body>
</html>
