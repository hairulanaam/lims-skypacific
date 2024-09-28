@extends('app-template.sidemenu')

@section('title', 'Kalibrasi')

@section('page-title', 'Kalibrasi')
@section('breadcrumb-menu', 'Kalibrasi')

@section('content')
<div class="flex flex-col p-5 bg-white rounded-md shadow-sm">
  <div class="flex flex-col sm:flex-row sm:justify-between mb-4">
    <button type="button" class="self-start w-auto px-4 h-10 mb-2 sm:mb-0 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-slide-down-animation-modal" data-hs-overlay="#hs-slide-down-animation-modal">
      Add
    </button>
    
    <div id="hs-slide-down-animation-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[300] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-slide-down-animation-modal-label">
      <div class="hs-overlay-animation-target hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-md sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto">
          <div class="flex justify-between items-center py-1.5 px-4 border-b">
            <h3 id="hs-slide-down-animation-modal-label" class="font-bold text-gray-800">
              Add Kalibrasi
            </h3>
            <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none" aria-label="Close" data-hs-overlay="#hs-slide-down-animation-modal">
              <span class="sr-only">Close</span>
              <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
              </svg>
            </button>
          </div>
          <div class="p-4 overflow-y-auto text-start">
            <div class="mb-2">
              <label class="block text-sm font-medium mb-2">Nama Alat</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
            </div>

            <div class="mb-2">
              <label class="block text-sm font-medium mb-2">Tanggal Kalibrasi</label>
              <div class="relative">
                <input type="date" id="checkin" name="checkin" class="peer py-3 px-2 block w-full bg-gray-100 border-transparent rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="hari/bln/tahun">
              </div>
            </div>

            <div class="mb-2">
              <label class="block text-sm font-medium mb-2">PIC</label>
              <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="">
            </div>

            <div class="">
              <label class="block text-sm font-medium mb-2">Upload File</label>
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

            <div class="mb-2">  
              <label class="block text-sm font-medium mb-2">Jenis Kalibrasi</label>
              <div class="hs-dropdown relative inline-flex">
                <button id="hs-dropdown-default" type="button" class="hs-dropdown-toggle py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-none bg-gray-100 text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                  Pilih Kategori
                  <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </button>
              
                <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-md rounded-lg p-1 space-y-0.5 mt-2 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-default">
                  <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                    Kategori Internal
                  </a>
                  <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                    Kategori External
                  </a>
                </div>
              </div>
            </div>

            <div class="mb-2">
              <label class="block text-sm font-medium mb-2">Keterangan</label>
              <textarea class="py-3 px-3 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" rows="3"></textarea>
            </div>
          </div>
          <div class="flex justify-end items-center gap-x-2 py-1.5 px-4 border-t">
            <button id="addButton" type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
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
  
      <div class="w-full sm:w-auto">
        <div class="relative max-w-xs">
          <label class="sr-only">Search</label>
          <input type="text" name="search" id="search" class="py-3 px-10 ps-8 block w-full border-gray-200 shadow-sm rounded-lg text-sm focus:z-10 focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Search for items">
          <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
              <svg class="size-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="8"></circle>
                  <path d="m21 21-4.3-4.3"></path>
              </svg>
          </div>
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
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tgl Kalibrasi</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">PIC</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Dokumen</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Jenis Kalibrasi</th>
              <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-800">Mikroskop Elektron</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">2024-05-10</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Skylab Manager</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">dokumen.pdf</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Jenis</td>             
              <td class="px-6 py-4 whitespace-nowrap text-sm justify-center flex gap-x-1">
                {{-- <button type="button" class="py-1.5 px-1.5 items-center rounded-lg justify-center bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-scroll-inside-body-modal-2" data-hs-overlay="#hs-scroll-inside-body-modal-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17v2h2l9-9-2-2-9 9zm12-8l2 2 4-4-2-2-4 4z" />
                    </svg>
                </button>     --}}
                
                <button type="button" class="py-1.5 px-1.5 items-center rounded-lg justify-center bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-scroll-inside-body-modal" data-hs-overlay="#hs-scroll-inside-body-modal">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17v2h2l9-9-2-2-9 9zm12-8l2 2 4-4-2-2-4 4z" />
                  </svg>
                </button>
                
                <div id="hs-scroll-inside-body-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[300] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-scroll-inside-body-modal-label">
                  <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-md sm:w-full m-3 h-[calc(100%-3.5rem)] sm:mx-auto">
                    <div class="max-h-full overflow-hidden flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto">
                      <div class="flex justify-between items-center py-1.5 px-4 border-b">
                        <h3 id="hs-scroll-inside-body-modal-label" class="font-bold text-gray-800">
                          Edit Kalibrasi
                        </h3>
                        <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none" aria-label="Close" data-hs-overlay="#hs-scroll-inside-body-modal">
                          <span class="sr-only">Close</span>
                          <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                          </svg>
                        </button>
                      </div>
                      <div class="p-4 overflow-y-auto text-start">
                        <div class="mb-2">
                          <label class="block text-sm font-medium mb-2">Nama Alat</label>
                          <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Mikroskop Elektron">
                        </div>
            
                        <div class="mb-2">
                          <label class="block text-sm font-medium mb-2">Tanggal Kalibrasi</label>
                          <div class="relative">
                            <input type="date" id="checkin" name="checkin" class="peer py-3 px-2 block w-full bg-gray-100 border-transparent rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="hari/bln/tahun">
                          </div>
                        </div>
            
                        <div class="mb-2">
                          <label class="block text-sm font-medium mb-2">PIC</label>
                          <input type="text" class="py-3 px-2 block w-full bg-gray-100 border-none rounded-lg text-sm focus:border-green-500 focus:ring-green-500 disabled:opacity-50 disabled:pointer-events-none" value="Skylab Manager">
                        </div>

                        <div class="mb-2">
                          <label class="block text-sm font-medium mb-2">Upload File</label>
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

                        <div class="">
                          <label class="block text-sm font-medium mb-2">Jenis Kalibrasi</label>
                          <div class="hs-dropdown relative inline-flex">
                            <button id="hs-dropdown-default" type="button" class="hs-dropdown-toggle py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-none bg-gray-100 text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                              Pilih Kategori
                              <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                          
                            <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-md rounded-lg p-1 space-y-0.5 mt-2 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full" role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-default">
                              <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                                Kategori Internal
                              </a>
                              <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100" href="#">
                                Kategori External
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="flex justify-end items-center gap-x-2 py-1.5 px-4 border-t">
                        <button id="simpanButton" type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-green-500 text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                          Simpan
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

  const dateInput = document.getElementById('checkin');
  
  dateInput.addEventListener('click', function() {
    this.showPicker(); 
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