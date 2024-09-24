@extends('app-template.sidemenu')

@section('title', 'Instrument')

@section('page-title', 'Instrument')
@section('breadcrumb-menu', 'Inventory')
@section('breadcrumb-submenu', 'Instrument')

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
              Add Instrument
            </h3>
            <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none" aria-label="Close" data-hs-overlay="#hs-scroll-inside-body-modal-1">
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
            
              <div class="cursor-pointer p-12 flex justify-center bg-white border border-dashed border-gray-300 rounded-xl" data-hs-file-upload-trigger="">
                <div class="text-center">
                  <span class="inline-flex justify-center items-center size-16 bg-gray-100 text-gray-800 rounded-full">
                    <svg class="shrink-0 size-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                      <polyline points="17 8 12 3 7 8"></polyline>
                      <line x1="12" x2="12" y1="3" y2="15"></line>
                    </svg>
                  </span>
            
                  <div class="mt-4 flex flex-wrap justify-center text-sm leading-6 text-gray-600">
                    <span class="pe-1 font-medium text-gray-800">
                      Drop your file here or
                    </span>
                    <span class="bg-white font-semibold text-green-500 hover:text-green-700 rounded-lg decoration-2 hover:underline focus-within:outline-none focus-within:ring-2 focus-within:ring-green-500 focus-within:ring-offset-2">browse</span>
                  </div>
            
                  <p class="mt-1 text-xs text-gray-400">
                    Pick a file up to 2MB.
                  </p>
                </div>
              </div>
            
              <div class="grid grid-cols-4 gap-x-2 empty:gap-0" data-hs-file-upload-previews=""></div>
            </div>

            <div class="grid grid-cols-12 gap-2 mb-4">
              <div class="col-span-4">
                  <label class="block text-sm font-medium mb-2">No Seri</label>
                  <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>

              <div class="col-span-8">
                <label class="block text-sm font-medium mb-2">Nama</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>
            </div>
          
            <div class="grid grid-cols-12 gap-2 text-start mb-4">
              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Merk</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>

              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Tipe</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2 text-start mb-4">
              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Vendor</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>

              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Lokasi</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2 text-start">
              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">Parameter</label>
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
              </div>

              <div class="col-span-6">
                <label class="block text-sm font-medium mb-2">File SOP</label>
                <div class="mb-2" data-hs-file-upload='{
                  "url": "/upload",
                  "maxFiles": 1,
                  "singleton": true
                }'>
                  <template data-hs-file-upload-preview="">
                    <div class="flex items-center w-full">
                      <span class="grow-0 overflow-hidden truncate" data-hs-file-upload-file-name=""></span>
                      <span class="grow-0">.</span>
                      <span class="grow-0" data-hs-file-upload-file-ext=""></span>
                    </div>
                  </template>
                
                  <button type="button" class="relative flex w-full border overflow-hidden border-gray-200 shadow-sm rounded-lg text-sm focus:outline-none focus:z-10 focus:border-green-500 disabled:opacity-50 disabled:pointer-events-none">
                    <span class="h-full py-3 px-2 bg-gray-100 text-nowrap">
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" style="fill: #808080;transform: ;msFilter:;"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm8 7h-1V4l5 5h-4z"></path></svg>
                    </span>
                    <span class="group grow flex overflow-hidden h-full py-3 px-2" data-hs-file-upload-previews="">
                      <span class="group-has-[div]:hidden text-gray-400">No Chosen File</span>
                    </span>
                    <span class="absolute top-0 left-0 w-full h-full" data-hs-file-upload-trigger=""></span>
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

    <div class="w-full sm:w-auto">
      <div class="relative max-w-xs">
        <label class="sr-only">Search</label>
        <input type="text" name="search" id="search" class="py-2.5 px-20 ps-9 block w-full border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Search for items">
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
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Nama</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Merk</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tipe</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Stok</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Lokasi</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Vendor</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Foto</th>
              <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800 cursor-pointer"  data-hs-overlay="#hs-scroll-inside-body-modal-3">Mikroskop Elektron</td>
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
                          Edit Instrument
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
                              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="200345">
                          </div>

                          <div class="col-span-6">
                            <label class="block text-sm font-medium mb-2">Nama</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Mikroskop Elektron">
                          </div>

                          <div class="col-span-2">
                            <label class="block text-sm font-medium mb-2">Stok</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="3" readonly="">
                          </div>
                        </div>
                      
                        <div class="grid grid-cols-12 gap-2 text-start mb-4">
                          <div class="col-span-6">
                            <label class="block text-sm font-medium mb-2">Merk</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Nikon">
                          </div>

                          <div class="col-span-6">
                            <label class="block text-sm font-medium mb-2">Tipe</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="E100">
                          </div>
                        </div>

                        <div class="grid grid-cols-12 gap-2 text-start mb-6">
                          <div class="col-span-6">
                            <label class="block text-sm font-medium mb-2">Vendor</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="PT. Microscope">
                          </div>

                          <div class="col-span-6">
                            <label class="block text-sm font-medium mb-2">Lokasi</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Lab Biologi">
                          </div>
                        </div>

                        <div class="grid grid-cols-12 gap-2 text-start mb-6">
                          <div class="col-span-6">
                            <label class="block text-sm font-medium mb-2">Parameter</label>
                            <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Electron">
                          </div>

                          <div class="col-span-6">
                            <label class="block text-sm font-medium mb-2">File SOP</label>
                            <div class="mb-2" data-hs-file-upload='{
                              "url": "/upload",
                              "maxFiles": 1,
                              "singleton": true
                            }'>
                              <template data-hs-file-upload-preview="">
                                <div class="flex items-center w-full">
                                  <span class="grow-0 overflow-hidden truncate" data-hs-file-upload-file-name=""></span>
                                  <span class="grow-0">.</span>
                                  <span class="grow-0" data-hs-file-upload-file-ext=""></span>
                                </div>
                              </template>
                            
                              <button type="button" class="relative flex w-full border overflow-hidden border-gray-200 shadow-sm rounded-lg text-sm focus:outline-none focus:z-10 focus:border-green-500 disabled:opacity-50 disabled:pointer-events-none">
                                <span class="h-full py-3 px-2 bg-gray-100 text-nowrap">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" style="fill: #808080;transform: ;msFilter:;"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm8 7h-1V4l5 5h-4z"></path></svg>
                                </span>
                                <span class="group grow flex overflow-hidden h-full py-3 px-2" data-hs-file-upload-previews="">
                                  <span class="group-has-[div]:hidden text-gray-400">No Chosen File</span>
                                </span>
                                <span class="absolute top-0 left-0 w-full h-full" data-hs-file-upload-trigger=""></span>
                              </button>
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
                            <label class="block text-sm font-medium mb-2">Tahun Beli</label>
                            <div class="relative">
                              <input type="text" class="peer py-3 px-4 ps-9 block w-full bg-gray-100 border-transparent rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none">
                              <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-2 peer-disabled:opacity-50 peer-disabled:pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" style="fill: #808080;transform: ;msFilter:;"><path d="M5 22h14c1.103 0 2-.897 2-2V6c0-1.103-.897-2-2-2h-2V2h-2v2H9V2H7v2H5c-1.103 0-2 .897-2 2v14c0 1.103.897 2 2 2zM5 7h14v2H5V7z"></path></svg>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="grid grid-cols-10 gap-2 text-start mb-2">
                          <div class="">
                            <label class="block text-sm font-medium mb-2">Kondisi</label>
                            <div class="hs-dropdown relative inline-flex">
                              <button id="hs-dropdown-default" type="button" class="hs-dropdown-toggle py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-none bg-gray-100 text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                                Pilih Kategori
                                <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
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
                        
                      </div>
                      <div class="flex justify-end items-center gap-x-2 py-1.5 px-4 border-t">
                        <button type="button" id="addItemButton" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                          Add
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <button id="deleteButton" class="w-7 h-7 bg-red-500 text-white rounded-lg flex items-center justify-center hover:bg-red-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.136 21H7.864a2 2 0 01-1.997-1.858L5 7m5-4h4a2 2 0 012 2v1H8V5a2 2 0 012-2zm-4 4h12" />
                  </svg>
                </button>

                <button type="button" class="py-1 px-2 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                  SOP
                  <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                  </svg>
                </button> 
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

  <div id="hs-scroll-inside-body-modal-3" class="hs-overlay hidden size-full fixed top-0 start-0 z-[300] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-scroll-inside-body-modal-label-3">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-3xl sm:w-full m-3 h-[calc(100%-3.5rem)] sm:mx-auto">
      <div class="max-h-full overflow-hidden flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto">
        <div class="flex justify-between items-center py-3 px-4 border-b">
          <h3 id="hs-scroll-inside-body-modal-label-3" class="font-bold text-gray-800">
            Detail Instrument
          </h3>
          <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none" aria-label="Close" data-hs-overlay="#hs-scroll-inside-body-modal-3">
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
                <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="200345" readonly="">
            </div>

            <div class="col-span-6">
              <label class="block text-sm font-medium mb-2">Nama</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Mikroskop Elektron" readonly="">
            </div>

            <div class="col-span-2">
              <label class="block text-sm font-medium mb-2">Stok</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="3" readonly="">
            </div>
          </div>
        
          <div class="grid grid-cols-12 gap-2 text-start mb-4">
            <div class="col-span-6">
              <label class="block text-sm font-medium mb-2">Merk</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Nikon" readonly="">
            </div>

            <div class="col-span-6">
              <label class="block text-sm font-medium mb-2">Tipe</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="E100" readonly="">
            </div>
          </div>

          <div class="grid grid-cols-12 gap-2 text-start mb-6">
            <div class="col-span-6">
              <label class="block text-sm font-medium mb-2">Vendor</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="PT. Microscope" readonly="">
            </div>

            <div class="col-span-6">
              <label class="block text-sm font-medium mb-2">Lokasi</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Lab Biologi" readonly="">
            </div>
          </div>

          <div class="grid grid-cols-12 gap-2 text-start mb-6">
            <div class="col-span-6">
              <label class="block text-sm font-medium mb-2">Parameter</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Electron" readonly="">
            </div>

            <div class="col-span-6">
              <label class="block text-sm font-medium mb-2">File SOP</label>
              <div class="mb-2" data-hs-file-upload='{
                "url": "/upload",
                "maxFiles": 1,
                "singleton": true
              }'>
                <template data-hs-file-upload-preview="">
                  <div class="flex items-center w-full">
                    <span class="grow-0 overflow-hidden truncate" data-hs-file-upload-file-name=""></span>
                    <span class="grow-0">.</span>
                    <span class="grow-0" data-hs-file-upload-file-ext=""></span>
                  </div>
                </template>
              
                <button type="button" class="relative flex w-full border overflow-hidden border-gray-200 shadow-sm rounded-lg text-sm focus:outline-none focus:z-10 focus:border-green-500 disabled:opacity-50 disabled:pointer-events-none">
                  <span class="h-full py-3 px-2 bg-gray-100 text-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" style="fill: #808080;transform: ;msFilter:;"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm8 7h-1V4l5 5h-4z"></path></svg>
                  </span>
                  <span class="group grow flex overflow-hidden h-full py-3 px-2" data-hs-file-upload-previews="">
                    <span class="group-has-[div]:hidden text-gray-400">No Chosen File</span>
                  </span>
                  <span class="absolute top-0 left-0 w-full h-full" data-hs-file-upload-trigger=""></span>
                </button>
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
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

</div>

<script>
  document.querySelectorAll('tr[data-hs-overlay]').forEach((row) => {
        row.addEventListener('click', function () {
            const modalId = row.getAttribute('data-hs-overlay');
            const modal = document.querySelector(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('block');
            }
        });
    });

    document.querySelectorAll('button[data-hs-overlay]').forEach((button) => {
        button.addEventListener('click', function () {
            const modalId = button.getAttribute('data-hs-overlay');
            const modal = document.querySelector(modalId);
            if (modal) {
                modal.classList.remove('block');
                modal.classList.add('hidden');
            }
        });
    });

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
              )
          }
      })
  });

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
  
</script>
@endsection
