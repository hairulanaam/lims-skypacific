@extends('app-template.sidemenu')

@section('title', 'Alat Umum')

@section('page-title', 'Alat Umum')
@section('breadcrumb-menu', 'Inventory')
@section('breadcrumb-submenu', 'Alat Umum')

@section('content')
<div class="flex flex-col p-5 bg-white rounded-md shadow-sm">
    <div class="flex flex-col sm:flex-row sm:justify-between mb-4">
        <div class="ml-3 hs-dropdown relative inline-flex">
            <button id="hs-dropdown-with-icons" type="button" class="hs-dropdown-toggle py-1 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-white dark:text-gray-800 dark:border-gray-200" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                Export
                <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-md rounded-lg p-1 space-y-0.5 mt-2 divide-y divide-gray-200 dark:bg-white dark:divide-gray-200" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-with-icons">
                <div class="py-2 first:pt-0 last:pb-0">
                    <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 dark:text-gray-800 dark:hover:bg-gray-50 dark:focus:bg-gray-50" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="16" height="16" viewBox="0 0 50 50">
                            <path d="M 28.875 0 C 28.855469 0.0078125 28.832031 0.0195313 28.8125 0.03125 L 0.8125 5.34375 C 0.335938 5.433594 -0.0078125 5.855469 0 6.34375 L 0 43.65625 C -0.0078125 44.144531 0.335938 44.566406 0.8125 44.65625 L 28.8125 49.96875 C 29.101563 50.023438 29.402344 49.949219 29.632813 49.761719 C 29.859375 49.574219 29.996094 49.296875 30 49 L 30 44 L 47 44 C 48.09375 44 49 43.09375 49 42 L 49 8 C 49 6.90625 48.09375 6 47 6 L 30 6 L 30 1 C 30.003906 0.710938 29.878906 0.4375 29.664063 0.246094 C 29.449219 0.0546875 29.160156 -0.0351563 28.875 0 Z M 28 2.1875 L 28 6.53125 C 27.867188 6.808594 27.867188 7.128906 28 7.40625 L 28 42.8125 C 27.972656 42.945313 27.972656 43.085938 28 43.21875 L 28 47.8125 L 2 42.84375 L 2 7.15625 Z M 30 8 L 47 8 L 47 42 L 30 42 L 30 37 L 34 37 L 34 35 L 30 35 L 30 29 L 34 29 L 34 27 L 30 27 L 30 22 L 34 22 L 34 20 L 30 20 L 30 15 L 34 15 L 34 13 L 30 13 Z M 36 13 L 36 15 L 44 15 L 44 13 Z M 6.6875 15.6875 L 12.15625 25.03125 L 6.1875 34.375 L 11.1875 34.375 L 14.4375 28.34375 C 14.664063 27.761719 14.8125 27.316406 14.875 27.03125 L 14.90625 27.03125 C 15.035156 27.640625 15.160156 28.054688 15.28125 28.28125 L 18.53125 34.375 L 23.5 34.375 L 17.75 24.9375 L 23.34375 15.6875 L 18.65625 15.6875 L 15.6875 21.21875 C 15.402344 21.941406 15.199219 22.511719 15.09375 22.875 L 15.0625 22.875 C 14.898438 22.265625 14.710938 21.722656 14.5 21.28125 L 11.8125 15.6875 Z M 36 20 L 36 22 L 44 22 L 44 20 Z M 36 27 L 36 29 L 44 29 L 44 27 Z M 36 35 L 36 37 L 44 37 L 44 35 Z"></path>
                        </svg>
                        Excel
                    </a>
                    <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 dark:text-gray-800 dark:hover:bg-gray-50 dark:focus:bg-gray-50" href="#">
                        <img class="w-4 h-auto" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAACXBIWXMAAAsTAAALEwEAmpwYAAACLUlEQVR4nO2YzUsVURjGf+JXcqWsBBVBiggFbxAkrQR34kJcKAaCu4jai+3a+A+ItFJCQldt2gRqC3UT4RcIhSJoiAqRLlrUIjJ14tArHC6D4T0fc89lHjicOzPnfZ73mTMz59wXUoSFyFF7B1QWg5EImAGu+DZiE7qZRaDaKnsCRr5JvwBkLGt4NdIMHMjvD8BVyzqxoq44bwFf5HgNuGlZK1bUFWcTsC3n1oFay3qxoq4464ENOb8JNIRqRKEO+CTXtoBGH6KuOG8Aq3J9F7jtQ9QVZw2wJGP2gDs+RF1xXgM+yrh94K4PUVecGWBeWzyzPkTz4bxsO7QhahMmG82CMpJIHlFq5B/URrCcgGekDHgDnMhL+iBUI50S90f6t6EaeSxxO9J/DtVIu8SdSa/2T0nkYUxQAfzQ4icJ+PP7UovvC9nIfS0+G7KRR1q8Ki6UJpSHMcFriT2VfjihPIwIVDn0u3y1+oFfsjgOeM7DmOCpxC3L8aCYOgaeAM9kxuZksXzxn7pWlISRCvmLquK6gYfAkFZZvKgWXFBGnkuMuvtHMQmfb1ty21fLeRgRZHMWwvPSzhjQI/UqVcMaF6P6uJFCMNIBvNe2JOquTwFtF8So0k8X0Au0WMojb4IqYDrnzv4G7mEXkWsjr2Ke9VETwaSM/MwxsSKzFJyRCW3MLHDdRCxJIyXyQreaiFjIwz2BJUSpEUE6I5YRpY9WsT5aUYG0vFE0RlLgGX8BLOq9fheWgQQAAAAASUVORK5CYII=">
                        PDF
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row w-full sm:justify-end sm:gap-2">
            <div class="w-full sm:w-auto py-2 sm:py-0">
                <div class="relative max-w-xs">
                    <div class="relative">
                        <input type="text" name="datefilter" value="" class="form-control py-3 px-8 ps-8 block w-full border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Range Tanggal" readonly="" />

                        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                            <svg class="size-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="inline-flex space-x-4 ml-1 mr-4">
            <!-- Dropdown Nama Alat -->
            <div class="ml-3 hs-dropdown relative inline-flex">
                <button id="hs-split-dropdown" type="button" class="hs-dropdown-toggle py-1 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-white dark:text-gray-800 dark:hover:bg-gray-50 dark:focus:bg-gray-50 whitespace-nowrap" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                    Nama ALat
                    <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div class="hs-dropdown-menu w-72 transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden z-10 bg-white shadow-md rounded-lg p-2 mt-2">
                    <template id="nama-alat-template">
                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-black hover:bg-gray-100 focus:outline-none" href="#"></a>
                    </template>
                    <div id="nama-alat-list"></div>
                </div>
            </div>

            <!-- Dropdown Vendor -->
            <div class="hs-dropdown relative inline-flex">
                <button id="dropdown-vendor" type="button" class="hs-dropdown-toggle py-1 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50">
                    Vendor
                    <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div class="hs-dropdown-menu w-72 transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden z-10 bg-white shadow-md rounded-lg p-2 mt-2">
                    <template id="vendor-template">
                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-black hover:bg-gray-100 focus:outline-none" href="#"></a>
                    </template>
                    <div id="vendor-list"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="-m-1.5 overflow-x-auto">
        <div class="p-1.5 min-w-full inline-block align-middle">
            <div class="overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Nama Alat</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Merk</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tipe</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Stok</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Vendor</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Foto</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-100">
                            <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">Mikroskop Elektron</td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Nikon</td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">E100</td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm text-center text-gray-800">3</td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Lab Biologi</td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">PT. Lab Microscope</td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm justify-center">
                                <img src="{{ asset('images/mikroskop.jpg') }}" class="w-11 h-11 border rounded-md object-cover" style="max-width: 44px; max-height: 44px;" alt="">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm justify-center flex gap-x-1">
                                <button type="button" class="py-1.5 px-1.5 items-center rounded-lg justify-center bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-scroll-inside-body-modal-2" data-hs-overlay="#hs-scroll-inside-body-modal-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17v2h2l9-9-2-2-9 9zm12-8l2 2 4-4-2-2-4 4z" />
                                    </svg>
                                </button>

                                <div id="hs-scroll-inside-body-modal-2" class="hs-overlay hidden size-full fixed top-0 start-0 z-[400] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-scroll-inside-body-modal-label-2">
                                    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-3xl sm:w-full m-3 h-[calc(100%-3.5rem)] sm:mx-auto">
                                        <div class="max-h-full overflow-hidden flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto">
                                            <div class="flex justify-between items-center py-1.5 px-4 border-b">
                                                <h3 id="hs-scroll-inside-body-modal-label-2" class="font-bold text-gray-800">
                                                    Detail
                                                </h3>
                                                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none" aria-label="Close" data-hs-overlay="#hs-scroll-inside-body-modal-2">
                                                    <span class="sr-only">Close</span>
                                                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M18 6 6 18"></path>
                                                        <path d="m6 6 12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="p-4 overflow-y-auto text-start">
                                                <div class="bg-white w-full flex justify-center mb-4 border rounded-xl">
                                                    <img src="{{ asset('images/mikroskop.jpg') }}" class="bg-cover bg-center rounded-xl" alt="...">
                                                </div>
                                                <div class="grid grid-cols-12 gap-2 mb-4">
                                                    <div class="col-span-4">
                                                        <label class="block text-sm font-medium mb-2">No Seri</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            200345
                                                        </div>
                                                    </div>

                                                    <div class="col-span-6">
                                                        <label class="block text-sm font-medium mb-2">Nama Alat</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            Mikroskop Elektron
                                                        </div>
                                                    </div>

                                                    <div class="col-span-2">
                                                        <label class="block text-sm font-medium mb-2">Stok</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            3
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-12 gap-2 text-start mb-4">
                                                    <div class="col-span-6">
                                                        <label class="block text-sm font-medium mb-2">Merk</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            Nikon
                                                        </div>
                                                    </div>

                                                    <div class="col-span-6">
                                                        <label class="block text-sm font-medium mb-2">Tipe</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            E100
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-12 gap-2 text-start mb-6">
                                                    <div class="col-span-6">
                                                        <label class="block text-sm font-medium mb-2">Vendor</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            PT. Microscope
                                                        </div>
                                                    </div>

                                                    <div class="col-span-6">
                                                        <label class="block text-sm font-medium mb-2">Lokasi</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            Lab Biologi
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-12 gap-2 text-start mb-6">
                                                    <div class="col-span-6">
                                                        <label class="block text-sm font-medium mb-2">Parameter</label>
                                                        <div class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50">
                                                            Electron
                                                        </div>
                                                    </div>
                                                </div>

                                                <label class="block text-sm font-medium mb-1">Detail Items</label>
                                                <div class="flex flex-col">
                                                    <div class="-m-1.5 overflow-x-auto">
                                                        <div class="p-1.5 min-w-full inline-block align-middle">
                                                            <div class="border rounded-lg divide-y divide-gray-200">
                                                                <div class="py-2 px-2">
                                                                    <div class="relative max-w-xs">
                                                                        <label class="sr-only">Search</label>
                                                                        <input type="text" name="hs-table-with-pagination-search" id="hs-table-with-pagination-search" class="py-2 px-3 ps-9 block w-full border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Search for items">
                                                                        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                                                                            <svg class="size-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <circle cx="11" cy="11" r="8"></circle>
                                                                                <path d="m21 21-4.3-4.3"></path>
                                                                            </svg>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="overflow-hidden">
                                                                    <table class="min-w-full divide-y divide-gray-200">
                                                                        <thead class="bg-gray-50">
                                                                            <tr>
                                                                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">No Inventaris</th>
                                                                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Thn Beli</th>
                                                                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Thn Kalibrasi</th>
                                                                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Thn Maintenance</th>
                                                                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kondisi</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="divide-y divide-gray-200">
                                                                            <tr>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">INV-2024-01</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-01-01</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-02-05</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-03-10</td>
                                                                                <td class="px-2 py-2 whitespace-nowrap text-sm text-center text-gray-800 ">
                                                                                    <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-lg text-xs font-medium bg-teal-100 text-teal-800">Layak</span>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">INV-2024-01</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-01-01</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-02-05</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-03-10</td>
                                                                                <td class="px-2 py-2 whitespace-nowrap text-sm text-center text-gray-800 ">
                                                                                    <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-lg text-xs font-medium bg-red-100 text-red-800">Tidak Layak</span>
                                                                                </td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">INV-2024-01</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-01-01</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-02-05</td>
                                                                                <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-03-10</td>
                                                                                <td class="px-2 py-2 whitespace-nowrap text-sm text-center text-gray-800 ">
                                                                                    <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-lg text-xs font-medium bg-gray-100 text-gray-800">Hilang</span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class=" px-4 justify-end">
                                                                    <nav class="flex items-center gap-x-1 justify-end" aria-label="Pagination">
                                                                        <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none" aria-label="Previous">
                                                                            <span aria-hidden="true">«</span>
                                                                            <span class="sr-only">Previous</span>
                                                                        </button>
                                                                        <button type="button" class="min-w-[40px] flex justify-center items-center text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 py-2.5 text-sm rounded-full disabled:opacity-50 disabled:pointer-events-none" aria-current="page">1</button>
                                                                        <button type="button" class="min-w-[40px] flex justify-center items-center text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 py-2.5 text-sm rounded-full disabled:opacity-50 disabled:pointer-events-none">2</button>
                                                                        <button type="button" class="min-w-[40px] flex justify-center items-center text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 py-2.5 text-sm rounded-full disabled:opacity-50 disabled:pointer-events-none">3</button>
                                                                        <button type="button" class="p-2.5 min-w-[40px] inline-flex justify-center items-center gap-x-2 text-sm rounded-full text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none" aria-label="Next">
                                                                            <span class="sr-only">Next</span>
                                                                            <span aria-hidden="true">»</span>
                                                                        </button>
                                                                    </nav>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav class="flex justify-end items-center gap-x-1" aria-label="Pagination">
                <button type="button" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex jusify-center items-center gap-x-2 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none" aria-label="Previous">
                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>
                    <span class="sr-only">Previous</span>
                </button>
                <div class="flex items-center gap-x-1">
                    <button type="button" class="min-h-[38px] min-w-[38px] flex justify-center items-center text-gray-800 hover:bg-gray-100 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none">1</button>
                    <button type="button" class="min-h-[38px] min-w-[38px] flex justify-center items-center text-gray-800 hover:bg-gray-100 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none">2</button>
                    <button type="button" class="min-h-[38px] min-w-[38px] flex justify-center items-center text-gray-800 hover:bg-gray-100 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none">3</button>
                </div>
                <button type="button" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex jusify-center items-center gap-x-2 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none" aria-label="Next">
                    <span class="sr-only">Next</span>
                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                </button>
            </nav>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const equipmentData = [{
                name: "Mikroskop Elektron",
                vendor: "Nikon",
                model: "E100",
                quantity: 3,
                location: "Lab Biologi",
                supplier: "PT. Lab Microscope",
                image: "{{ asset('images/mikroskop.jpg') }}"
            },
            // You can add more equipment data here
        ];

        const namaAlatListContainer = document.getElementById("nama-alat-list");
        const namaAlatTemplate = document.getElementById("nama-alat-template");
        const vendorListContainer = document.getElementById("vendor-list");
        const vendorTemplate = document.getElementById("vendor-template");

        // Populate the Nama Alat dropdown
        const uniqueEquipmentNames = [...new Set(equipmentData.map(e => e.name))];
        uniqueEquipmentNames.forEach(name => {
            const clone = namaAlatTemplate.content.cloneNode(true);
            const anchor = clone.querySelector("a");
            anchor.textContent = name;
            anchor.addEventListener('click', function() {
                // Implement any logic you need when an equipment name is selected
                console.log(`Selected Equipment: ${name}`);
            });
            namaAlatListContainer.appendChild(clone);
        });

        // Populate the Vendor dropdown
        const uniqueVendors = [...new Set(equipmentData.map(e => e.vendor))];
        uniqueVendors.forEach(vendor => {
            const clone = vendorTemplate.content.cloneNode(true);
            const anchor = clone.querySelector("a");
            anchor.textContent = vendor;
            anchor.addEventListener('click', function() {
                // Implement any logic you need when a vendor is selected
                console.log(`Selected Vendor: ${vendor}`);
            });
            vendorListContainer.appendChild(clone);
        });
    });
</script>
@endsection