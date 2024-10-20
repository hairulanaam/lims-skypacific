@extends('app-template.sidemenu')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')
@section('breadcrumb-menu', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
  <div class="col-span-1 p-3 bg-white rounded-xl shadow-sm w-full">
    <p class="font-medium text-sm text-gray-400 items-start">
      Kalibrasi
    </p>

    <div class="min-w-full inline-block align-middle">
      <div class="overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <div class="flex flex-row gap-1 my-1">
            <img src="{{ asset('images/warning-green.png') }}" class="w-auto h-3" alt="">
            <p class="text-sm text-green-500">Kalibrasi alat kurang dari 7 hari</p>
          </div>
          <thead class="">
            <tr class="">
              <th scope="col" class="px-2 py-2 text-start text-xs font-medium text-gray-500 uppercase">Nama Alat</th>
              <th scope="col" class="px-2 py-2 text-start text-xs font-medium text-gray-500 uppercase">Tgl Kalibrasi</th>
            </tr>
          </thead>
          <tbody class="">
            <tr class="">
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800">Mikroskop</td>
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800 rounded-lg">
                <span class="bg-green-100 text-green-700 inline-block px-2 py-0.5 rounded-lg">15-10-2024</span>
              </td>
            </tr>
            <tr class="">
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800">Mikroskop</td>
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800 rounded-lg">
                <span class="bg-green-100 text-green-700 inline-block px-2 py-0.5 rounded-lg">15-10-2024</span>
              </td>
            </tr>
            <tr class="">
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800">Mikroskop</td>
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800 rounded-lg">
                <span class="bg-green-100 text-green-700 inline-block px-2 py-0.5 rounded-lg">15-10-2024</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-span-1 p-3 bg-white rounded-xl shadow-sm w-full">
    <p class="font-medium text-sm text-gray-400 items-start">
      Maintenance
    </p>

    <div class="min-w-full inline-block align-middle">
      <div class="overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <div class="flex flex-row gap-1 my-1">
            <img src="{{ asset('images/warning-green.png') }}" class="w-auto h-3" alt="">
            <p class="text-sm text-green-500">Maintenance alat kurang dari 7 hari</p>
          </div>
          <thead class="">
            <tr class="">
              <th scope="col" class="px-2 py-2 text-start text-xs font-medium text-gray-500 uppercase">Nama Alat</th>
              <th scope="col" class="px-2 py-2 text-start text-xs font-medium text-gray-500 uppercase">Tgl Maintenance</th>
            </tr>
          </thead>
          <tbody class="">
            <tr class="">
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800">Mikroskop</td>
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800 rounded-lg">
                <span class="bg-green-100 text-green-700 inline-block px-2 py-0.5 rounded-lg">15-10-2024</span>
              </td>
            </tr>
            <tr class="">
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800">Mikroskop</td>
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800 rounded-lg">
                <span class="bg-green-100 text-green-700 inline-block px-2 py-0.5 rounded-lg">15-10-2024</span>
              </td>
            </tr>
            <tr class="">
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800">Mikroskop</td>
              <td class="px-2 py-1 whitespace-nowrap text-sm text-start text-gray-800 rounded-lg">
                <span class="bg-green-100 text-green-700 inline-block px-2 py-0.5 rounded-lg">15-10-2024</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-span-1 p-3 bg-white rounded-xl shadow-sm w-full">
    <p class="font-medium text-sm text-gray-400 items-start">
      Top Peminjaman
    </p>

    <div class="min-w-full inline-block align-middle">
      <div class="overflow-hidden">
        <table class="min-w-full border-separate border-spacing-2">
          <thead class="">
            <tr class="">
              <th scope="col" class="bg-green-100 rounded-lg px-1 py-2 text-center text-xs font-medium text-green-700 uppercase">NO</th>
              <th scope="col" class="bg-green-100 rounded-lg px-2 py-2 text-center text-xs font-medium text-green-700 uppercase">Nama</th>
              <th scope="col" class="bg-green-100 rounded-lg px-2 py-2 text-center text-xs font-medium text-green-700 uppercase">Alat</th>
            </tr>
          </thead>
          <tbody class="">
            <tr class="">
              <td class="px-1 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">1</td>
              <td class="px-2 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">John Brown</td>
              <td class="px-2 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">Mikroskop</td>
            </tr>
            <tr class="">
              <td class="px-1 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">2</td>
              <td class="px-2 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">John Brown</td>
              <td class="px-2 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">Mikroskop</td>
            </tr>
            <tr class="">
              <td class="px-1 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">3</td>
              <td class="px-2 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">John Brown</td>
              <td class="px-2 py-0.5 whitespace-nowrap text-sm text-center text-gray-800">Mikroskop</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
  <div class="col-span-2 p-3 bg-white rounded-xl shadow-sm w-full">
    <p class="font-medium text-sm text-gray-400 items-start">
      Peminjaman Alat
    </p>

    {{-- <div class=" flex justify-end w-full sm:w-auto py-2 sm:py-0 mb-1">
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
    </div> --}}
    <div id="bar-charts"></div>
  </div>

  <div class="col-span-1 p-3 bg-white rounded-xl shadow-sm w-full">
    <p class="font-medium text-sm text-gray-400 items-start">
      Kondisi Alat
    </p>
    
    <div class="flex flex-col justify-center items-center">
      <div id="donut-charts" class="mb-1"></div> 
      {{-- <p class="text-md text-gray-800">100 <span>Alat</span></p>  --}}

      <div class="flex flex-row justify-between gap-x-3">
        <div class="flex flex-col items-start">
          <div class="flex flex-row">
            <div class="w-2.5 h-2.5 bg-[#008000] rounded-full my-auto"></div>
              <div class="flex flex-col">
                <p class="text-sm ml-1.5 text-gray-800">Layak</p>
                <p class="text-sm ml-1.5 ">80</p> 
              </div>
          </div>
        </div>

        <div class="flex flex-col items-start">
          <div class="flex flex-row">
            <div class="w-2.5 h-2.5 bg-[#CCFFCC] rounded-full my-auto"></div>
              <div class="flex flex-col">
                <p class="text-sm ml-1.5 text-gray-800">Tidak Layak</p>
                <p class="text-sm ml-1.5">15</p> 
              </div>
          </div>
        </div>

        <div class="flex flex-col items-start">
          <div class="flex flex-row">
            <div class="w-2.5 h-2.5 bg-[#0F4D0F] rounded-full my-auto"></div>
              <div class="flex flex-col">
                <p class="text-sm ml-1.5 text-gray-800">Hilang</p>
                <p class="text-sm ml-1.5">5</p> 
              </div>
          </div>
        </div>

        {{-- <div class="flex flex-col items-start">
          <div class="flex items-center">
            <div class="w-2.5 h-2.5 bg-[#0F4D0F] rounded-full"></div>
            <p class="text-sm ml-1 text-gray-800">Hilang</p>
          </div>
  .5        <p class="text-sm ml-3">5</p> 
  .5      </div> --}}
      </div>
    </div>
  </div>
  
</div>

<div class="flex flex-col p-3 bg-white rounded-xl shadow-sm">
  <div class="flex justify-between">
    <h4 class="font-medium text-sm text-gray-400">
      Riwayat Peminjaman Alat
    </h4>
    
    <a href="{{ route('page.kalibrasi') }}">
      <div class="flex gap-2">
        <p class="font-medium text-sm text-green-500">
          See all
        </p>
        <img src="{{ asset('images/right-arrow.png') }}" class="h-5 w-auto align-middle" alt="">
      </div>
    </a>
  </div>

  <div class="-m-1.5 overflow-x-auto">
    <div class="p-1.5 min-w-full inline-block align-middle">
      <div class="overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Nama Peminjam</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tanggal Peminjaman</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tanggal Pengembalian</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">PIC</th>
              <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Tanda Tangan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">John Brown</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">6-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">20-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Manajer Skylab</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm ">
                <img src="" class="w-11 h-11 border rounded-md object-cover" style="max-width: 44px; max-height: 44px;" alt="">
              </td>              
            </tr>

            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">John Brown</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">6-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">20-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Manajer Skylab</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm ">
                <img src="" class="w-11 h-11 border rounded-md object-cover" style="max-width: 44px; max-height: 44px;" alt="">
              </td>              
            </tr>

            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">John Brown</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">6-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">20-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Manajer Skylab</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm ">
                <img src="" class="w-11 h-11 border rounded-md object-cover" style="max-width: 44px; max-height: 44px;" alt="">
              </td>              
            </tr>

            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">John Brown</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">6-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">20-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Manajer Skylab</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm ">
                <img src="" class="w-11 h-11 border rounded-md object-cover" style="max-width: 44px; max-height: 44px;" alt="">
              </td>              
            </tr>

            <tr class="hover:bg-gray-100">
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">John Brown</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">6-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">20-10-2024</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-800">Manajer Skylab</td>
              <td class="px-6 py-2 whitespace-nowrap text-sm ">
                <img src="" class="w-11 h-11 border rounded-md object-cover" style="max-width: 44px; max-height: 44px;" alt="">
              </td>              
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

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

@push('scripts')
<script>
  window.addEventListener('load', () => {
    var options = {
          series: [{
          name: 'Instrument',
          data: [44, 55, 57, 56, 61]
        }, {
          name: 'Alat Lapangan',
          data: [76, 85, 101, 98, 87]
        }, {
          name: 'Alat Umum',
          data: [35, 41, 36, 26, 45]
        }],
          chart: {
          type: 'bar',
          height: 250
        },
        colors: ['#008000', '#CCFFCC', '#0F4D0F'],
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '80%',
            endingShape: 'rounded'
          },
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['transparent']
        },
        xaxis: {
          categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun'],
        },
        yaxis: {
          title: {
            text: 'Total Alat'
          }
        },
        fill: {
          opacity: 1
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " Alat yang dipinjam"
            }
          }
        }
        };

        var chart = new ApexCharts(document.querySelector("#bar-charts"), options);
        chart.render();
  });

  window.addEventListener('load', () => {
    var options = {
          series: [80, 13, 3],
          chart: {
            type: 'donut',
            height: 200, 
            width: 200  
        },
        legend: {
          position: 'bottom',
          show: false
        },
        colors: ['#008000', '#CCFFCC', '#0F4D0F'],
        labels: ['Kondisi Layak', 'Kondisi Tidak Layak', 'Hilang'],
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
        };

        var chart = new ApexCharts(document.querySelector("#donut-charts"), options);
        chart.render();
  });
</script>
@endpush