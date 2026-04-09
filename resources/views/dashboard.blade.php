<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style> [x-cloak] { display: none !important; } </style>
    <script>
        window.API_BASE_URL = window.location.origin;
    </script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900" x-data="libraryApp">

    <!-- Notifications -->
    <div class="fixed top-4 right-4 z-50 space-y-2 pointer-events-none">
        <template x-for="n in notifications" :key="n.id">
            <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-8" x-transition:enter-end="opacity-100 transform translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" :class="n.type === 'error' ? 'bg-red-600' : 'bg-green-600'" class="px-6 py-4 rounded-2xl shadow-2xl text-white pointer-events-auto flex items-center min-w-[320px] backdrop-blur-sm bg-opacity-95">
                <span class="flex-1" x-text="n.message"></span>
                <button @click="notifications = notifications.filter(notif => notif.id !== n.id)" class="ml-4 focus:outline-none">&times;</button>
            </div>
        </template>
    </div>

    <div x-show="!token" x-cloak class="min-h-screen flex items-center justify-center">
        <p class="text-gray-500">Redirecting to login...</p>
    </div>

    <div x-show="token" x-cloak class="min-h-screen">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center font-bold text-xl text-blue-600">
                            LibraryApp
                        </div>
                        <div class="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
                            <a href="#" @click.prevent="switchTab('books')" :class="{'border-blue-500 text-gray-900': currentTab === 'books', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': currentTab !== 'books'}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Books 
                                <span x-show="globalSearch" class="ml-2 px-2 py-0.5 text-xs font-bold rounded-full bg-blue-100 text-blue-600" x-text="bookTotal || 0"></span>
                            </a>
                            <a href="#" @click.prevent="switchTab('authors')" :class="{'border-blue-500 text-gray-900': currentTab === 'authors', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': currentTab !== 'authors'}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Authors
                                <span x-show="globalSearch" class="ml-2 px-2 py-0.5 text-xs font-bold rounded-full bg-green-100 text-green-600" x-text="authorTotal || 0"></span>
                            </a>
                            <a href="#" @click.prevent="switchTab('publishers')" :class="{'border-blue-500 text-gray-900': currentTab === 'publishers', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': currentTab !== 'publishers'}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Publishers
                                <span x-show="globalSearch" class="ml-2 px-2 py-0.5 text-xs font-bold rounded-full bg-purple-100 text-purple-600" x-text="publisherTotal || 0"></span>
                            </a>
                        </div>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:items-center">
                        <div class="relative mr-4">
                            <input type="text" x-model.debounce.500ms="globalSearch" placeholder="Search..." class="pl-3 pr-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64 shadow-sm transition-all">
                        </div>
                        <button @click="logout" type="button" class="bg-white p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none">Logout</button>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div x-show="currentTab === 'books'">
                <div class="py-4">
                    <div class="sm:flex sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate">Books</h2>

                        </div>
                        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
                            <select x-model="bookFilters.author_id" @change="currentPage = 1; fetchBooks()" class="text-sm border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="">All Authors</option>
                                <template x-for="a in allAuthors" :key="a.id">
                                    <option :value="a.id" x-text="a.name"></option>
                                </template>
                            </select>
                            <select x-model="bookFilters.publisher_id" @change="currentPage = 1; fetchBooks()" class="text-sm border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="">All Publishers</option>
                                <template x-for="p in allPublishers" :key="p.id">
                                    <option :value="p.id" x-text="p.name"></option>
                                </template>
                            </select>
                            <button @click="openBookModal" type="button" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl shadow-md text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Add New Book
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col mt-4">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Photo</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer" @click="toggleSort('title')">Title <span x-show="sortBy === 'title'" x-text="sortOrder === 'asc' ? '↑' : '↓'"></span></th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Genre</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Author</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Publisher</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer" @click="toggleSort('published_year')">Year <span x-show="sortBy === 'published_year'" x-text="sortOrder === 'asc' ? '↑' : '↓'"></span></th>
                                            <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="book in books" :key="book.id">
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <template x-if="book.photo"><img :src="getPhotoUrl(book.photo)" class="h-10 w-10 rounded object-cover"></template>
                                                    <template x-if="!book.photo"><span class="text-xs text-gray-400">No Photo</span></template>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="book.title"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="book.genre"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="book.author ? book.author.name : '-'"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="book.publisher ? book.publisher.name : '-'"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="book.published_year"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <a href="#" @click.prevent="editBook(book)" class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-all mr-2">Edit</a>
                                                    <a href="#" @click.prevent="deleteBook(book.id)" class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-all">Delete</a>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="books.length === 0"><td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No books found.</td></tr>
                                    </tbody>
                                </table>
                                <!-- Pagination -->
                                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                                    <div class="flex-1 flex justify-between sm:hidden">
                                        <button @click="prevPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-4 py-2 border border-transparent text-sm font-semibold rounded-xl text-slate-700 bg-slate-100 hover:bg-slate-200 shadow-sm disabled:opacity-50 transition-all">Previous</button>
                                        <button @click="nextPage" :disabled="currentPage === lastPage" class="ml-3 relative inline-flex items-center px-4 py-2 border border-transparent text-sm font-semibold rounded-xl text-slate-700 bg-slate-100 hover:bg-slate-200 shadow-sm disabled:opacity-50 transition-all">Next</button>
                                    </div>
                                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                        <div>
                                            <p class="text-sm text-gray-700">Page <span class="font-medium" x-text="currentPage"></span> of <span class="font-medium" x-text="lastPage"></span></p>
                                        </div>
                                        <div>
                                            <nav class="relative z-0 inline-flex rounded-xl shadow-sm -space-x-px">
                                                <button @click="prevPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-r-gray-200 bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 disabled:opacity-50 transition-all">Prev</button>
                                                <button @click="nextPage" :disabled="currentPage === lastPage" class="relative inline-flex items-center px-4 py-2 rounded-r-xl border-l border-l-gray-200 bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 disabled:opacity-50 transition-all">Next</button>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="currentTab === 'authors'">
                <div class="py-4">
                    <div class="sm:flex sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate">Authors</h2>

                        </div>
                        <button @click="openAuthorModal" type="button" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl shadow-md text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Add New Author
                        </button>
                    </div>
                </div>
                <div class="flex flex-col mt-4">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Photo</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer" @click="toggleSort('name')">Name <span x-show="sortBy === 'name'" x-text="sortOrder === 'asc' ? '↑' : '↓'"></span></th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Books Written</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bio</th>
                                            <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="author in authors" :key="author.id">
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <template x-if="author.photo"><img :src="getPhotoUrl(author.photo)" class="h-10 w-10 rounded-full object-cover"></template>
                                                    <template x-if="!author.photo"><span class="text-xs text-gray-400">No Photo</span></template>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="author.name"></td>
                                                <td class="px-6 py-4 text-sm text-gray-500">
                                                    <div class="flex flex-wrap gap-1">
                                                        <template x-for="b in author.books" :key="b.id">
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700" x-text="b.title"></span>
                                                        </template>
                                                        <template x-if="!author.books || author.books.length === 0">
                                                            <span class="text-xs text-gray-400 italic">No books yet</span>
                                                        </template>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-500" x-text="author.bio || '-'"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <a href="#" @click.prevent="editAuthor(author)" class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-all mr-2">Edit</a>
                                                    <a href="#" @click.prevent="deleteAuthor(author.id)" class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-all">Delete</a>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="authors.length === 0"><td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No authors found.</td></tr>
                                    </tbody>
                                </table>
                                <!-- Pagination -->
                                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                        <div>
                                            <p class="text-sm text-gray-700">Page <span class="font-medium" x-text="currentPage"></span> of <span class="font-medium" x-text="lastPage"></span></p>
                                        </div>
                                        <div>
                                            <nav class="relative z-0 inline-flex rounded-xl shadow-sm -space-x-px">
                                                <button @click="prevPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-r-gray-200 bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 disabled:opacity-50 transition-all">Prev</button>
                                                <button @click="nextPage" :disabled="currentPage === lastPage" class="relative inline-flex items-center px-4 py-2 rounded-r-xl border-l border-l-gray-200 bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 disabled:opacity-50 transition-all">Next</button>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="currentTab === 'publishers'">
                <div class="py-4">
                    <div class="sm:flex sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate">Publishers</h2>

                        </div>
                        <button @click="openPublisherModal" type="button" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl shadow-md text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Add New Publisher
                        </button>
                    </div>
                </div>
                <div class="flex flex-col mt-4">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Photo</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer" @click="toggleSort('name')">Name <span x-show="sortBy === 'name'" x-text="sortOrder === 'asc' ? '↑' : '↓'"></span></th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                                            <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="pub in publishers" :key="pub.id">
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <template x-if="pub.photo"><img :src="getPhotoUrl(pub.photo)" class="h-10 w-10 rounded object-cover"></template>
                                                    <template x-if="!pub.photo"><span class="text-xs text-gray-400">No Photo</span></template>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="pub.name"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="pub.address"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <a href="#" @click.prevent="viewPublisher(pub)" class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 rounded-xl hover:bg-green-200 transition-all mr-2">View Profile</a>
                                                    <a href="#" @click.prevent="editPublisher(pub)" class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-all mr-2">Edit</a>
                                                    <a href="#" @click.prevent="deletePublisher(pub.id)" class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-all">Delete</a>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="publishers.length === 0"><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No publishers found.</td></tr>
                                    </tbody>
                                </table>
                                <!-- Pagination -->
                                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                        <div>
                                            <p class="text-sm text-gray-700">Page <span class="font-medium" x-text="currentPage"></span> of <span class="font-medium" x-text="lastPage"></span></p>
                                        </div>
                                        <div>
                                            <nav class="relative z-0 inline-flex rounded-xl shadow-sm -space-x-px">
                                                <button @click="prevPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-r-gray-200 bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 disabled:opacity-50 transition-all">Prev</button>
                                                <button @click="nextPage" :disabled="currentPage === lastPage" class="relative inline-flex items-center px-4 py-2 rounded-r-xl border-l border-l-gray-200 bg-slate-100 text-sm font-semibold text-slate-700 hover:bg-slate-200 disabled:opacity-50 transition-all">Next</button>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- MODALS -->

    <!-- Author Modal -->
    <div x-show="showAuthorModal" class="fixed z-50 inset-0 overflow-y-auto" x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 opacity-75" @click="showAuthorModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full sm:p-8">
                <form @submit.prevent="saveAuthor">
                    <h3 class="text-xl font-bold text-gray-900 mb-6" x-text="authorForm.id ? 'Edit Author' : 'Add Author'"></h3>
                    <div class="flex flex-col md:flex-row gap-6">
                        <!-- Photo Preview Column -->
                        <div class="w-full md:w-1/3">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Photo</label>
                            <div class="relative group cursor-pointer" @click="$refs.authorPhotoInput.click()">
                                <div class="w-full aspect-square rounded-2xl bg-gray-100 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400 group-hover:bg-blue-50">
                                    <template x-if="authorForm.photoPreview">
                                        <img :src="authorForm.photoPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!authorForm.photoPreview">
                                        <div class="flex flex-col items-center text-gray-400">
                                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-xs font-medium">Upload Photo</span>
                                        </div>
                                    </template>
                                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="text-white text-xs font-bold">Change Photo</span>
                                    </div>
                                </div>
                                <input type="file" @change="handlePhotoChange($event, 'author')" x-ref="authorPhotoInput" class="hidden">
                            </div>
                            <template x-if="formErrors.photo">
                                <p class="mt-2 text-xs text-red-600 font-medium" x-text="formErrors.photo[0]"></p>
                            </template>
                        </div>

                        <!-- Form Fields Column -->
                        <div class="w-full md:w-2/3 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Name</label>
                                <input type="text" x-model="authorForm.name" required placeholder="Enter author name" class="mt-1 block w-full border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.name}">
                                <template x-if="formErrors.name">
                                    <p class="mt-1 text-xs text-red-600 font-medium" x-text="formErrors.name[0]"></p>
                                </template>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Bio</label>
                                <textarea x-model="authorForm.bio" rows="4" placeholder="Tell us about the author..." class="mt-1 block w-full border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.bio}"></textarea>
                                <template x-if="formErrors.bio">
                                    <p class="mt-1 text-xs text-red-600 font-medium" x-text="formErrors.bio[0]"></p>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6 flex justify-end">
                        <button type="button" @click="showAuthorModal = false" class="mr-3 rounded-xl px-5 py-2.5 bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 active:scale-95 transition-all">Cancel</button>
                        <button type="submit" class="rounded-xl px-5 py-2.5 bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Publisher Modal -->
    <div x-show="showPublisherModal" class="fixed z-50 inset-0 overflow-y-auto" x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 opacity-75" @click="showPublisherModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full sm:p-8">
                <form @submit.prevent="savePublisher">
                    <h3 class="text-xl font-bold text-gray-900 mb-6" x-text="publisherForm.id ? 'Edit Publisher' : 'Add Publisher'"></h3>
                    <div class="flex flex-col md:flex-row gap-6">
                        <!-- Photo Preview Column -->
                        <div class="w-full md:w-1/3">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Photo</label>
                            <div class="relative group cursor-pointer" @click="$refs.publisherPhotoInput.click()">
                                <div class="w-full aspect-square rounded-2xl bg-gray-100 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400 group-hover:bg-blue-50">
                                    <template x-if="publisherForm.photoPreview">
                                        <img :src="publisherForm.photoPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!publisherForm.photoPreview">
                                        <div class="flex flex-col items-center text-gray-400">
                                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-xs font-medium">Upload Photo</span>
                                        </div>
                                    </template>
                                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="text-white text-xs font-bold">Change Photo</span>
                                    </div>
                                </div>
                                <input type="file" @change="handlePhotoChange($event, 'publisher')" x-ref="publisherPhotoInput" class="hidden">
                            </div>
                            <template x-if="formErrors.photo">
                                <p class="mt-2 text-xs text-red-600 font-medium" x-text="formErrors.photo[0]"></p>
                            </template>
                        </div>

                        <!-- Form Fields Column -->
                        <div class="w-full md:w-2/3 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Name</label>
                                <input type="text" x-model="publisherForm.name" required placeholder="Enter publisher name" class="mt-1 block w-full border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.name}">
                                <template x-if="formErrors.name">
                                    <p class="mt-1 text-xs text-red-600 font-medium" x-text="formErrors.name[0]"></p>
                                </template>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Address</label>
                                <input type="text" x-model="publisherForm.address" required placeholder="Enter address" class="mt-1 block w-full border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.address}">
                                <template x-if="formErrors.address">
                                    <p class="mt-1 text-xs text-red-600 font-medium" x-text="formErrors.address[0]"></p>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6 flex justify-end">
                        <button type="button" @click="showPublisherModal = false" class="mr-3 rounded-xl px-5 py-2.5 bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 active:scale-95 transition-all">Cancel</button>
                        <button type="submit" class="rounded-xl px-5 py-2.5 bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Publisher Details Modal -->
    <div x-show="showPublisherDetailModal" class="fixed z-50 inset-0 overflow-y-auto" x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 opacity-75" @click="showPublisherDetailModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full sm:p-6">
                <div>
                    <div class="flex items-center space-x-4">
                        <template x-if="activePublisher.photo">
                            <img :src="getPhotoUrl(activePublisher.photo)" class="h-16 w-16 rounded object-cover shadow">
                        </template>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900" x-text="activePublisher.name"></h3>
                            <p class="mt-1 text-sm text-gray-500" x-text="activePublisher.address"></p>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h4 class="text-lg font-medium text-gray-900 border-b pb-2 mb-3">Books Released by Publisher</h4>
                        <ul class="border border-gray-200 rounded-md divide-y divide-gray-200 max-h-60 overflow-y-auto">
                            <template x-for="b in activePublisher.books" :key="b.id">
                                <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                                    <div class="w-0 flex-1 flex items-center">
                                        <span class="ml-2 flex-1 w-0 truncate">
                                            <strong x-text="b.title"></strong> 
                                            <span class="text-gray-500">by</span> 
                                            <span x-text="b.author ? b.author.name : 'Unknown'"></span>
                                        </span>
                                    </div>
                                    <div class="ml-4 flex-shrink-0 text-gray-500 text-xs px-2 py-1 bg-gray-100 rounded-full" x-text="b.published_year"></div>
                                </li>
                            </template>
                            <li x-show="!activePublisher.books || activePublisher.books.length === 0" class="pl-3 pr-4 py-3 text-sm text-gray-500 italic">
                                No books found for this publisher yet.
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6 flex justify-end">
                    <button type="button" @click="showPublisherDetailModal = false" class="rounded-xl px-8 py-2.5 bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div x-show="showConfirmModal" class="fixed z-[60] inset-0 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-md transition-opacity" @click="showConfirmModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-middle bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md sm:w-full p-8 border border-white/20">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-50 mb-6">
                        <svg class="h-10 w-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Wait a minute!</h3>
                    <p class="text-gray-500 leading-relaxed px-4" x-text="confirmMessage"></p>
                </div>
                <div class="mt-8 flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:space-x-3">
                    <button @click="onConfirm(); showConfirmModal = false" class="w-full inline-flex justify-center rounded-2xl px-6 py-3 bg-red-500 text-white text-base font-bold shadow-lg shadow-red-200 hover:bg-red-600 active:scale-95 transition-all outline-none">
                        Yes, delete it
                    </button>
                    <button @click="showConfirmModal = false" class="w-full inline-flex justify-center rounded-2xl px-6 py-3 bg-slate-100 text-slate-700 text-base font-bold hover:bg-slate-200 active:scale-95 transition-all outline-none">
                        Nevermind
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Book Modal -->
    <div x-show="showBookModal" class="fixed z-50 inset-0 overflow-y-auto" x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 opacity-75" @click="showBookModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full sm:p-8">
                <form @submit.prevent="saveBook">
                    <h3 class="text-xl font-bold text-gray-900 mb-6" x-text="bookForm.id ? 'Edit Book' : 'Add Book'"></h3>
                    <div class="flex flex-col md:flex-row gap-6">
                        <!-- Photo Preview Column -->
                        <div class="w-full md:w-1/3">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Photo</label>
                            <div class="relative group cursor-pointer" @click="$refs.bookPhotoInput.click()">
                                <div class="w-full aspect-[3/4] rounded-2xl bg-gray-100 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400 group-hover:bg-blue-50">
                                    <template x-if="bookForm.photoPreview">
                                        <img :src="bookForm.photoPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!bookForm.photoPreview">
                                        <div class="flex flex-col items-center text-gray-400">
                                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            <span class="text-xs font-medium text-center px-2">Upload Book Cover</span>
                                        </div>
                                    </template>
                                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="text-white text-xs font-bold">Change Cover</span>
                                    </div>
                                </div>
                                <input type="file" @change="handlePhotoChange($event, 'book')" x-ref="bookPhotoInput" class="hidden">
                            </div>
                            <template x-if="formErrors.photo">
                                <p class="mt-2 text-xs text-red-600 font-medium" x-text="formErrors.photo[0]"></p>
                            </template>
                        </div>

                        <!-- Form Fields Column -->
                        <div class="w-full md:w-2/3 grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Title</label>
                                <input type="text" x-model="bookForm.title" required placeholder="Enter book title" class="mt-1 block w-full border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.title}">
                                <template x-if="formErrors.title">
                                    <p class="mt-1 text-xs text-red-600 font-medium" x-text="formErrors.title[0]"></p>
                                </template>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Genre</label>
                                    <input type="text" x-model="bookForm.genre" required placeholder="Genre" class="mt-1 block w-full border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.genre}">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Year</label>
                                    <input type="number" x-model="bookForm.published_year" required placeholder="Year" class="mt-1 block w-full border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.published_year}">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Author</label>
                                <select x-model="bookForm.author_id" required class="mt-1 block w-full bg-white border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.author_id}">
                                    <option value="">Select Author</option>
                                    <template x-for="author in allAuthors" :key="author.id">
                                        <option :value="author.id" x-text="author.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Publisher</label>
                                <select x-model="bookForm.publisher_id" required class="mt-1 block w-full bg-white border border-gray-300 rounded-xl py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm" :class="{'border-red-500': formErrors.publisher_id}">
                                    <option value="">Select Publisher</option>
                                    <template x-for="pub in allPublishers" :key="pub.id">
                                        <option :value="pub.id" x-text="pub.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6 flex justify-end">
                        <button type="button" @click="showBookModal = false" class="mr-3 rounded-xl px-5 py-2.5 bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 active:scale-95 transition-all">Cancel</button>
                        <button type="submit" class="rounded-xl px-5 py-2.5 bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 hover:shadow-lg active:scale-95 transition-all">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('libraryApp', () => ({
                token: localStorage.getItem('token') || null,
                user: JSON.parse(localStorage.getItem('auth_user')) || null,
                currentTab: 'books',
                globalSearch: '',
                
                // Pagination & Sorting state
                currentPage: 1,
                lastPage: 1,
                sortBy: 'id',
                sortOrder: 'asc',

                // Dropdown lists
                allAuthors: [],
                allPublishers: [],

                // Active Tab Content
                authors: [],
                publishers: [],
                books: [],

                // Filters
                bookFilters: { author_id: '', publisher_id: '' },
                
                showAuthorModal: false,
                authorForm: { id: null, name: '', bio: '', photo: null, photoPreview: null },
                
                showPublisherModal: false,
                publisherForm: { id: null, name: '', address: '', photo: null, photoPreview: null },

                showPublisherDetailModal: false,
                activePublisher: { name: '', address: '', photo: null, books: [] },
                
                // Search result totals
                bookTotal: 0,
                authorTotal: 0,
                publisherTotal: 0,
                
                showBookModal: false,
                bookForm: { id: null, title: '', genre: '', author_id: '', publisher_id: '', published_year: '', photo: null, photoPreview: null },

                // Delete Confirmation
                showConfirmModal: false,
                confirmMessage: '',
                onConfirm: null,

                // UI Feedback state
                notifications: [],
                formErrors: {},

                notify(message, type = 'success') {
                    const id = Date.now();
                    this.notifications.push({ id, message, type });
                    setTimeout(() => {
                        this.notifications = this.notifications.filter(n => n.id !== id);
                    }, 5000);
                },

                clearErrors() {
                    this.formErrors = {};
                },

                init() {
                    if (this.token) {
                        this.loadInitialData();
                        this.$watch('globalSearch', (val) => { 
                            this.currentPage = 1; 
                            if (val) {
                                this.fetchAllTabs();
                            } else {
                                this.fetchCurrentTabData();
                            }
                        });
                    } else {
                        window.location.href = '/login';
                    }
                },

                fetchAllTabs() {
                    this.fetchBooks();
                    this.fetchAuthors();
                    this.fetchPublishers();
                },

                loadInitialData() {
                    // Populate dropdowns used in forms and filters
                    this.apiFetch('/api/authors?per_page=999').then(res => this.allAuthors = (res.data && res.data.data) ? res.data.data : (res.data || []));
                    this.apiFetch('/api/publishers?per_page=999').then(res => this.allPublishers = (res.data && res.data.data) ? res.data.data : (res.data || []));
                    this.fetchCurrentTabData();
                },

                switchTab(tab) {
                    this.currentTab = tab;
                    this.currentPage = 1;
                    this.sortBy = 'id';
                    this.sortOrder = 'asc';
                    this.fetchCurrentTabData();
                },

                fetchCurrentTabData() {
                    if (this.currentTab === 'books') this.fetchBooks();
                    if (this.currentTab === 'authors') this.fetchAuthors();
                    if (this.currentTab === 'publishers') this.fetchPublishers();
                },

                toggleSort(field) {
                    if (this.sortBy === field) {
                        this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.sortBy = field;
                        this.sortOrder = 'asc';
                    }
                    this.fetchCurrentTabData();
                },

                prevPage() { if (this.currentPage > 1) { this.currentPage--; this.fetchCurrentTabData(); } },
                nextPage() { if (this.currentPage < this.lastPage) { this.currentPage++; this.fetchCurrentTabData(); } },

                apiFetch(endpoint, options = {}) {
                    const url = window.API_BASE_URL ? (window.API_BASE_URL + endpoint) : endpoint;
                    const headers = { 
                        'Accept': 'application/json', 
                        'Content-Type': 'application/json' 
                    };
                    if (this.token) {
                        headers['Authorization'] = `Bearer ${this.token}`;
                    }
                    return fetch(url, { headers, ...options }).then(this.handleResponse.bind(this));
                },

                apiFetchForm(endpoint, formData) {
                    const url = window.API_BASE_URL ? (window.API_BASE_URL + endpoint) : endpoint;
                    const headers = { 'Accept': 'application/json' };
                    if (this.token) {
                        headers['Authorization'] = `Bearer ${this.token}`;
                    }
                    return fetch(url, { method: 'POST', headers, body: formData }).then(this.handleResponse.bind(this));
                },

                async handleResponse(response) {
                    const text = await response.text();
                    let data; try { data = text ? JSON.parse(text) : {}; } catch(e) { data = {}; }
                    
                    if (response.status === 401) {
                        this.logout();
                        throw new Error('Unauthorized');
                    }
                    
                    if (!response.ok) {
                        if (response.status === 422) {
                            this.formErrors = data.errors || {};
                        }
                        let errorMsg = data.message || 'Request failed';
                        this.notify(errorMsg, 'error');
                        throw new Error(errorMsg);
                    }
                    
                    if (data.message && (response.status !== 200 || ['POST', 'PUT', 'DELETE'].includes(response.config?.method || ''))) {
                        this.notify(data.message, 'success');
                    }
                    
                    return data;
                },

                logout() {
                    if (this.token) {
                        this.apiFetch('/api/logout', { method: 'POST' }).finally(() => {
                            this.token = ''; localStorage.removeItem('token'); window.location.href = '/login';
                        });
                    } else {
                        window.location.href = '/login';
                    }
                },

                handlePhotoChange(event, formType) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            if (formType === 'author') this.authorForm.photoPreview = e.target.result;
                            if (formType === 'publisher') this.publisherForm.photoPreview = e.target.result;
                            if (formType === 'book') this.bookForm.photoPreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                        
                        if (formType === 'author') this.authorForm.photo = file;
                        if (formType === 'publisher') this.publisherForm.photo = file;
                        if (formType === 'book') this.bookForm.photo = file;
                    }
                },

                getPhotoUrl(path) {
                    if (!path) return '';
                    return '/storage/' + path;
                },

                // Authors logic
                fetchAuthors() {
                    const params = new URLSearchParams({
                        page: this.currentPage,
                        per_page: 5,
                        search: this.globalSearch,
                        sort_by: this.sortBy,
                        sort_order: this.sortOrder
                    });
                    this.apiFetch(`/api/authors?${params}`).then(res => {
                        const p = res.data || {};
                        this.authors = p.data || (Array.isArray(p) ? p : []);
                        this.authorTotal = p.total || this.authors.length;
                        this.currentPage = p.current_page || 1;
                        this.lastPage = p.last_page || 1;
                    });
                },
                saveAuthor() {
                    const isEdit = !!this.authorForm.id;
                    const url = isEdit ? `/api/authors/${this.authorForm.id}` : '/api/authors';
                    const fd = new FormData();
                    fd.append('name', this.authorForm.name);
                    fd.append('bio', this.authorForm.bio || '');
                    if (this.authorForm.photo instanceof File) fd.append('photo', this.authorForm.photo);
                    if (isEdit) fd.append('_method', 'PUT');

                    this.apiFetchForm(url, fd).then(() => {
                        this.fetchAuthors();
                        this.showAuthorModal = false;
                        this.loadInitialData(); // Refresh dropdowns
                    }).catch(err => this.notify('Failed to save author: ' + err.message, 'error'));
                },
                editAuthor(item) {
                    this.clearErrors();
                    const { books, ...cleanItem } = item;
                    this.authorForm = { ...cleanItem, photo: null, photoPreview: this.getPhotoUrl(item.photo) };
                    this.$nextTick(() => { if(this.$refs.authorPhotoInput) this.$refs.authorPhotoInput.value = ''; });
                    this.showAuthorModal = true;
                },
                deleteAuthor(id) {
                    this.confirmMessage = 'Are you sure you want to delete this author? This action cannot be undone.';
                    this.onConfirm = () => {
                        this.apiFetch(`/api/authors/${id}`, { method: 'DELETE' }).then(() => { 
                            this.fetchAuthors(); 
                            this.loadInitialData(); 
                        }).catch(err => this.notify(err.message, 'error'));
                    };
                    this.showConfirmModal = true;
                },
                openAuthorModal() {
                    this.clearErrors();
                    this.authorForm = { id: null, name: '', bio: '', photo: null, photoPreview: null };
                    if(this.$refs.authorPhotoInput) this.$refs.authorPhotoInput.value = '';
                    this.showAuthorModal = true;
                },

                // Publishers logic
                fetchPublishers() {
                    const params = new URLSearchParams({
                        page: this.currentPage,
                        per_page: 5,
                        search: this.globalSearch,
                        sort_by: this.sortBy,
                        sort_order: this.sortOrder
                    });
                    this.apiFetch(`/api/publishers?${params}`).then(res => {
                        const p = res.data || {};
                        this.publishers = p.data || (Array.isArray(p) ? p : []);
                        this.publisherTotal = p.total || this.publishers.length;
                        this.currentPage = p.current_page || 1;
                        this.lastPage = p.last_page || 1;
                    });
                },
                savePublisher() {
                    const isEdit = !!this.publisherForm.id;
                    const url = isEdit ? `/api/publishers/${this.publisherForm.id}` : '/api/publishers';
                    const fd = new FormData();
                    fd.append('name', this.publisherForm.name);
                    fd.append('address', this.publisherForm.address || '');
                    if (this.publisherForm.photo instanceof File) fd.append('photo', this.publisherForm.photo);
                    if (isEdit) fd.append('_method', 'PUT');

                    this.apiFetchForm(url, fd).then(() => {
                        this.fetchPublishers();
                        this.showPublisherModal = false;
                        this.loadInitialData(); // Refresh dropdowns
                    }).catch(err => this.notify('Failed to save publisher: ' + err.message, 'error'));
                },
                editPublisher(item) {
                    this.clearErrors();
                    const { books, ...cleanItem } = item;
                    this.publisherForm = { ...cleanItem, photo: null, photoPreview: this.getPhotoUrl(item.photo) };
                    this.$nextTick(() => { if(this.$refs.publisherPhotoInput) this.$refs.publisherPhotoInput.value = ''; });
                    this.showPublisherModal = true;
                },
                deletePublisher(id) {
                    this.confirmMessage = 'Are you sure you want to delete this publisher? All associated records might be affected.';
                    this.onConfirm = () => {
                        this.apiFetch(`/api/publishers/${id}`, { method: 'DELETE' }).then(() => { 
                            this.fetchPublishers(); 
                            this.loadInitialData();
                        }).catch(err => this.notify(err.message, 'error'));
                    };
                    this.showConfirmModal = true;
                },
                openPublisherModal() {
                    this.clearErrors();
                    this.publisherForm = { id: null, name: '', address: '', photo: null, photoPreview: null };
                    if(this.$refs.publisherPhotoInput) this.$refs.publisherPhotoInput.value = '';
                    this.showPublisherModal = true;
                },
                viewPublisher(pub) {
                    this.apiFetch(`/api/publishers/${pub.id}`).then(res => {
                        this.activePublisher = res.data || res;
                        this.showPublisherDetailModal = true;
                    }).catch(err => this.notify('Error loading details: ' + err.message, 'error'));
                },

                // Books logic
                fetchBooks() {
                    const params = new URLSearchParams({
                        page: this.currentPage,
                        per_page: 5,
                        search: this.globalSearch,
                        author_id: this.bookFilters.author_id,
                        publisher_id: this.bookFilters.publisher_id,
                        sort_by: this.sortBy,
                        sort_order: this.sortOrder
                    });
                    this.apiFetch(`/api/books?${params}`).then(res => {
                        const p = res.data || {};
                        this.books = p.data || (Array.isArray(p) ? p : []);
                        this.bookTotal = p.total || this.books.length;
                        this.currentPage = p.current_page || 1;
                        this.lastPage = p.last_page || 1;
                    });
                },
                saveBook() {
                    const isEdit = !!this.bookForm.id;
                    const url = isEdit ? `/api/books/${this.bookForm.id}` : '/api/books';
                    const fd = new FormData();
                    fd.append('title', this.bookForm.title);
                    fd.append('genre', this.bookForm.genre || '');
                    fd.append('author_id', this.bookForm.author_id);
                    fd.append('publisher_id', this.bookForm.publisher_id);
                    fd.append('published_year', this.bookForm.published_year);
                    if (this.bookForm.photo instanceof File) fd.append('photo', this.bookForm.photo);
                    if (isEdit) fd.append('_method', 'PUT');

                    this.apiFetchForm(url, fd).then(() => {
                        this.fetchBooks();
                        this.showBookModal = false;
                    }).catch(err => this.notify('Failed to save book: ' + err.message, 'error'));
                },
                editBook(item) {
                    this.clearErrors();
                    const { author, publisher, ...cleanItem } = item;
                    this.bookForm = { ...cleanItem, photo: null, photoPreview: this.getPhotoUrl(item.photo) };
                    this.$nextTick(() => { if(this.$refs.bookPhotoInput) this.$refs.bookPhotoInput.value = ''; });
                    this.showBookModal = true;
                },
                deleteBook(id) {
                    this.confirmMessage = 'Are you sure you want to delete this book?';
                    this.onConfirm = () => {
                        this.apiFetch(`/api/books/${id}`, { method: 'DELETE' }).then(() => this.fetchBooks()).catch(err => this.notify(err.message, 'error'));
                    };
                    this.showConfirmModal = true;
                },
                openBookModal() {
                    this.clearErrors();
                    this.bookForm = { id: null, title: '', genre: '', author_id: '', publisher_id: '', published_year: '', photo: null, photoPreview: null };
                    if(this.$refs.bookPhotoInput) this.$refs.bookPhotoInput.value = '';
                    this.showBookModal = true;
                }
            }));
        });
    </script>
</body>
</html>
