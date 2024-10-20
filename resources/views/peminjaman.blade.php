@extends('app-template.sidemenu')
@vite(['resources/js/signature.js', 'resources/css/signature.css'])

@section('title', content: 'peminjaman')

@section('page-title', 'peminjaman')
@section('breadcrumb-menu', 'Inventory')
@section('breadcrumb-submenu', 'peminjaman')

@section('content')
<div class="flex flex-col p-5 bg-white rounded-md shadow-sm">
  <div class="flex flex-col sm:flex-row sm:justify-between mb-4">
    <button type="button" class="self-start w-auto px-4 h-10 mb-2 sm:mb-0 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-scroll-inside-body-modal-1" data-hs-overlay="#hs-scroll-inside-body-modal-1">
      Add
    </button>

    <div id="hs-scroll-inside-body-modal-1" class="hs-overlay hidden size-full fixed top-0 start-0 z-[300] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-scroll-inside-body-modal-label-1">
      <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-2xl sm:w-full m-3 h-[calc(100%-3.5rem)] sm:mx-auto">
        <div class="max-h-full overflow-hidden flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto">
          <div class="flex justify-between items-center py-1.5 px-4 border-b">
            <h3 id="hs-scroll-inside-body-modal-label-1" class="font-bold">
              Add peminjaman
            </h3>
            <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none" aria-label="Close" data-hs-overlay="#hs-scroll-inside-body-modal-1" id="closeButton">
              <span class="sr-only">Close</span>
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
              </svg>
            </button>
          </div>
          <div class="p-4 overflow-y-auto">
            <div class="mb-4" data-hs-file-upload='{
              "url": "/upload",
              "acceptedFiles": "image/*",
              "autoHideTrigger": false,
              "extensions": {
                "default": {
                  "class": "shrink-0 size-5"
                },
                "xls": {
                  "class": "shrink-0 size-5"
                },
                "zip": {
                  "class": "shrink-0 size-5"
                },
                "csv": {
                  "icon": "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4\"/><path d=\"M14 2v4a2 2 0 0 0 2 2h4\"/><path d=\"m5 12-3 3 3 3\"/><path d=\"m9 18 3-3-3-3\"/></svg>",
                  "class": "shrink-0 size-5"
                }
              }
            }'>
              <template data-hs-file-upload-preview="">
                <div class="relative mt-2 p-2 bg-white border border-gray-200 rounded-xl">
                  <img class="mb-2 w-full object-cover rounded-lg" data-dz-thumbnail="">

                  <div class="mb-1 flex justify-between items-center gap-x-3 whitespace-nowrap">
                    <div class="w-10">
                      <span class="text-sm text-gray-800">
                        <span data-hs-file-upload-progress-bar-value="">0</span>%
                      </span>
                    </div>

                    <div class="flex items-center gap-x-2">
                      <button type="button" class="text-gray-500 hover:text-gray-800 focus:outline-none focus:text-gray-800" data-hs-file-upload-remove="">
                        <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M3 6h18"></path>
                          <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                          <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                          <line x1="10" x2="10" y1="11" y2="17"></line>
                          <line x1="14" x2="14" y1="11" y2="17"></line>
                        </svg>
                      </button>
                    </div>
                  </div>

                  <div class="flex w-full h-2 bg-gray-200 rounded-full overflow-hidden" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" data-hs-file-upload-progress-bar="">
                    <div class="flex flex-col justify-center rounded-full overflow-hidden bg-green-500 text-xs text-white text-center whitespace-nowrap transition-all duration-500 hs-file-upload-complete:bg-green-500" style="width: 0" data-hs-file-upload-progress-bar-pane=""></div>
                  </div>
                </div>
              </template>
            </div>

            <div class="grid grid-cols-12 gap-2 text-start mb-4">
              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Nama Peminjam</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>

              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">PIC</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2 text-start mb-4">
              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Tanggal Pinjam</label>
                <input type="date" id="checkin" name="checkin" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="hh/bb/tttt">
              </div>

              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Tanggal Pengembalian</label>
                <input type="date" id="checkin" name="checkin" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="hh/bb/tttt">
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2 text-start mb-4">
              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Lokasi</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>

              <div class="col-span-6 md:col-span-6 signature-app">
                <label class="block text-sm font-medium mb-2">Tanda Tangan</label>
                <div class="container ">
                  <canvas id="signature-pad" width="400" height="200" style="border: 2px solid darkgrey;"></canvas>
                  <div class="flex space-x-2 mb-0">
                    <button id="clear-button" class="mt-2 py-1 px-4 bg-red-500 text-white rounded hover:bg-red-600">Hapus</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
              <div class="p-1.5 min-diw-full inline-block align-middle">
                <div class="flex justify-between">
                  <button type="button" class="px-4 m-3 h-10 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-stacked-overlays-2" data-hs-overlay="#hs-stacked-overlays-2" data-hs-overlay-options='{
                                    "isClosePrev": false
                                  }'>
                    Add Detail Item
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="flex justify-end items-center gap-x-2 py-1.5 px-4 border-t">
            <button type="button" id="addButton" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
              Add
            </button>
          </div>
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
    <div class="ml-3 w-full sm:w-auto">
      <div class="relative max-w-xs">
        <label class="sr-only">Search</label>
        <input type="text" name="search" id="search" class="py-3 px-20 ps-9 block w-full border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Search for items">
        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
          <svg class="size-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.3-4.3"></path>
          </svg>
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
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Nama Peminjam</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">signature</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tanggal Peminjaman</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tanggal Pengembalian</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">PIC</th>
              <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">Hanif</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm justify-center">
                <img src="{{ asset('signature/signature.png') }}" class="w-17 h-13 border rounded-md object-cover" style="max-width: 75px; max-height: 50px;" alt="">
              </td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-11-07</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-11-24</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Akbar</td>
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
                        <div class="grid grid-cols-12 gap-2 mb-4">
                          <div class="col-span-6">
                            <label class="block  text-sm font-medium mb-2">Nama Peminjam</label>
                            <input type="text" class="  py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Hanif" readonly>
                          </div>

                          <div class="col-span-6">
                            <label class="block  text-sm font-medium mb-2">PIC</label>
                            <input type="text" class="  py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Akbar" readonly>
                          </div>
                        </div>

                        <div class="grid grid-cols-12 gap-2 text-start mb-4">
                          <div class="col-span-6">
                            <label class="block  text-sm font-medium mb-2">Tanggal Peminjaman</label>
                            <input type="text" class=" py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="2024-11-07" readonly>
                          </div>

                          <div class="col-span-6">
                            <label class="block   text-sm font-medium mb-2">Tanggal Pengembalian</label>
                            <input type="text" class=" py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="2024-12-01" readonly>
                          </div>
                        </div>

                        <div class="grid grid-cols-12 gap-2 text-start mb-4">
                          <div class="col-span-6">
                            <label class="block  text-sm font-medium mb-2">Lokasi</label>
                            <input type="text" class=" py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="PLN Grati" readonly>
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
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">No Inventaris</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Nama Items</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tanggal Aktual Pengembalian</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Durasi Pemninjaman</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kondisi Awal</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kondisi Akhir</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                                      </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                      <tr>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">INV-2024-01</td>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Beaker</td>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-11-23</td>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">14 hari</td>
                                        <td class="px-2 py-2 whitespace-nowrap text-sm text-center text-gray-800 ">
                                          <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-lg text-xs font-medium bg-blue-100 text-blue-800"> Layak</span>
                                        </td>
                                        <td class="px-2 py-2 whitespace-nowrap text-sm text-center text-gray-800 ">
                                          <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-lg text-xs font-medium bg-blue-100 text-blue-800"> Layak</span>
                                        </td>
                                        <td class="px-6 py-2 text-center text-sm text-gray-800 break-words" style="max-width: 300px;">
                                          heksakosioiheksekontaeksafobia ppppppp
                                        </td>
                                      </tr>
                                      <tr>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">INV-2024-02</td>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Microscope</td>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-11-21</td>
                                        <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">14 Hari</td>
                                        <td class="px-2 py-2 whitespace-nowrap text-sm text-center text-gray-800 ">
                                          <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-lg text-xs font-medium bg-blue-100 text-blue-800">Layak</span>
                                        </td>
                                        <td class="px-2 py-2 whitespace-nowrap text-sm text-center text-gray-800 ">
                                          <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-lg text-xs font-medium bg-red-100 text-red-800">Tidak Layak</span>
                                        </td>
                                        <td class="px-6 py-2 text-center text-sm text-gray-800 break-words" style="max-width: 300px;">
                                          heksakosioiheksekontaeksafobia
                                        </td>
                                      </tr>
                                    </tbody>
                                  </table>
                                </div>


                                <div class="flex justify-between">
                                  <button type="button" class="px-4 m-3 h-10 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-stacked-overlays-2" data-hs-overlay="#hs-stacked-overlays-2" data-hs-overlay-options='{
                                    "isClosePrev": false
                                  }'>
                                    Add
                                  </button>


                                  <div class="px-4 justify-end">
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

                      <div class="flex justify-end items-center gap-x-2 py-1.5 px-4 border-t">
                        {{-- <button type="button" class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-green-500 text-black hover:border-green-700 hover:text-green-700 focus:outline-none focus:border-green-700 focus:text-green-700 disabled:opacity-50 disabled:pointer-events-none">
                          Edit
                        </button> --}}

                        <button type="button" id="simpanButton" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                          Simpan
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <div id="hs-stacked-overlays-2" class="hs-overlay  hidden size-full fixed top-0 start-0 z-[500] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-stacked-overlays-2-label">
                  <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-md sm:w-full m-3 sm:mx-auto">
                    <div class="flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto">
                      <div class="flex justify-between items-center py-1.5 px-4 border-b">
                        <h3 id="hs-stacked-overlays-2-label" class="font-bold text-gray-800">
                          Add Item
                        </h3>
                        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none" aria-label="Close" data-hs-overlay="#hs-stacked-overlays-2" data-hs-overlay-options='{"isClosePrev": false}'>
                          <span class="sr-only">Close</span>
                          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                          </svg>
                        </button>
                      </div>
                      <div class="p-4 overflow-y-auto">
                        <div class="grid grid-cols-10 gap-2 text-start mb-2">
                          <div class="col-span-5">
                            <label class="block text-sm font-medium mb-2">No Inventaris</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none">
                          </div>

                          <div class="col-span-5">
                            <label class="block text-sm font-medium mb-2">Nama Item</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none">
                          </div>
                        </div>

                        <div class="grid grid-cols-10 gap-2 text-start mb-2">
                          <div class="col-span-5">
                            <label class="block text-sm font-medium mb-2">Tanggal Aktual Kembali</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none">
                          </div>
                        </div>
                        <div class="grid grid-cols-10 gap-2 text-start mb-2">
                          <div class="col-span-5">
                            <label class="block text-sm font-medium mb-2">Kondisi Awal</label>
                            <div class="hs-dropdown relative inline-flex">
                              <button id="hs-dropdown-default" type="button" class="hs-dropdown-toggle py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-none bg-gray-100 text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                Pilih Kategori
                                <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                  <path d="m6 9 6 6 6-6" />
                                </svg>
                              </button>
                              <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-md rounded-lg p-1 space-y-0.5 mt-2 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-default">
                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                                  Layak
                                </a>
                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                                  Tidak Layak
                                </a>
                              </div>
                            </div>
                          </div>
                          <div class="col-span-5">
                            <label class="block text-sm font-medium mb-2">Kondisi Akhir</label>
                            <div class="hs-dropdown relative inline-flex">
                              <button id="hs-dropdown-default" type="button" class="hs-dropdown-toggle py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-none bg-gray-100 text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                Pilih Kategori
                                <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                  <path d="m6 9 6 6 6-6" />
                                </svg>
                              </button>

                              <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-md rounded-lg p-1 space-y-0.5 mt-2 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-default">
                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                                  Layak
                                </a>
                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                                  Tidak Layak
                                </a>
                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                                  Hilang
                                </a>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="grid grid-cols-10 gap-6 text-start mb-2">
                          <div class="col-span-10 ">
                            <label class="block text-sm font-medium mb-2">Keterangan</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none">
                          </div>
                        </div>
                      </div>
                      <div class="flex justify-end items-center gap-x-2 py-1.5 px-4 border-t">
                        <button type="button" id="addItemButton" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none"> Add </button>
                      </div>
                    </div>
                  </div>
                </div>
                <button id="deleteButton" class="w-7 h-7 bg-red-500 text-white rounded-lg flex items-center justify-center hover:bg-red-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.136 21H7.864a2 2 0 01-1.997-1.858L5 7m5-4h4a2 2 0 012 2v1H8V5a2 2 0 012-2zm-4 4h12" />
                  </svg>
                </button>
            </tr>
            </td>

          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('addItemButton').addEventListener('click', function() {
    Swal.fire({
      title: 'Data sudah benar?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#48bb78',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Simpan'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire(
          'Disimpan',
          'Data telah berhasil disimpan',
          'success'
        )
      }
    })
  });

  document.getElementById('simpanButton').addEventListener('click', function() {
    Swal.fire({
      title: 'Data sudah benar?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#48bb78',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Simpan'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire(
          'Disimpan',
          'Data telah berhasil disimpan',
          'success'
        )
      }
    })
  });

  document.getElementById('deleteButton').addEventListener('click', function() {
    Swal.fire({
      title: 'Anda Yakin?',
      text: "Data akan terhapus dari tabel",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#48bb78',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Hapus'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire(
          'Data Dihapus',
          'Data anda telah terhapus',
          'success'
        )
      }
    })
  });

  function clearSignaturePad() {
    const canvas = document.getElementById('signature-pad');
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  }

  document.getElementById('addButton').addEventListener('click', function() {
    Swal.fire({
      title: 'Data sudah benar?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#48bb78',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Simpan'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire(
          'Disimpan',
          'Data telah berhasil disimpan',
          'success'
        );
        clearSignaturePad();
      }
    });
  });

  document.addEventListener("DOMContentLoaded", function() {
    const users = [{
      user: "Hanif",
      borrowDate: "2024-11-07",
      returnDate: "2024-12-01",
      pic: "Akbar",
      signature: "{{ asset('signature/signature.png') }}"
    }];

    const userListContainer = document.getElementById("user-list");
    const userListTemplate = document.getElementById("user-list-template");
    const tableBody = document.querySelector("tbody");

    const usersDropdown = [...new Set(users.map(user => user.user))];
    usersDropdown.forEach(user => {
      const clone = userListTemplate.content.cloneNode(true);
      const anchor = clone.querySelector("a");
      anchor.textContent = `${user}`;
      anchor.addEventListener('click', function() {
        const filteredUsers = users.filter(u => u.user === user);
        tableBody.innerHTML = filteredUsers.map(user => `
        <tr class="hover:bg-gray-100">
          <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">${user.user}</td>
          <td class="px-6 py-2 whitespace-nowrap text-sm justify-center">
            <img src="${user.signature}" class="w-17 h-13 border rounded-md object-cover" style="max-width: 75px; max-height: 50px;" alt="">
          </td>
          <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">${user.borrowDate}</td>
          <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">${user.returnDate}</td>
          <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">${user.pic}</td>
          <td class="px-6 py-4 whitespace-nowrap text-center text-sm justify-center flex gap-x-1">
            <button type="button" class="py-1.5 px-1.5 items-center rounded-lg justify-center bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17v2h2l9-9-2-2-9 9zm12-8l2 2 4-4-2-2-4 4z" />
              </svg>
            </button>
          </td>
        </tr>
      `).join('');
      });
      userListContainer.appendChild(clone);
    });

    const assetListContainer = document.getElementById("asset-list");
    const assetListTemplate = document.getElementById("asset-list-template");

    const pics = [...new Set(users.map(user => user.pic))];
    pics.forEach(pic => {
      const clone = assetListTemplate.content.cloneNode(true);
      const anchor = clone.querySelector("a");
      anchor.textContent = `${pic}`;
      anchor.addEventListener('click', function() {
        const filteredUsers = users.filter(user => user.pic === pic);
        tableBody.innerHTML = filteredUsers.map(user => `
        <tr class="hover:bg-gray-100">
          <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">${user.user}</td>
          <td class="px-6 py-2 whitespace-nowrap text-sm justify-center">
            <img src="${user.signature}" class="w-17 h-13 border rounded-md object-cover" style="max-width: 75px; max-height: 50px;" alt="">
          </td>
          <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">${user.borrowDate}</td>
          <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">${user.returnDate}</td>
          <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">${user.pic}</td>
          <td class="px-6 py-4 whitespace-nowrap text-center text-sm justify-center flex gap-x-1">
            <button type="button" class="py-1.5 px-1.5 items-center rounded-lg justify-center bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17v2h2l9-9-2-2-9 9zm12-8l2 2 4-4-2-2-4 4z" />
              </svg>
            </button>
          </td>
        </tr>
      `).join('');
      });
      assetListContainer.appendChild(clone);
    });
  });
</script>
@endsection


@section('daterangepicker')
<script type="text/javascript">
  $(function() {
    $('input[name="datefilter"]').daterangepicker({
      autoUpdateInput: false,
      locale: {
        cancelLabel: 'Clear'
      }
    });

    $('input[name="datefilter"]').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
    });

    $('input[name="datefilter"]').on('cancel.daterangepicker', function(ev, picker) {
      $(this).val('');
    });
  });
</script>
@endsection