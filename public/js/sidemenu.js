// Ambil semua elemen dropdown
const allDropdown = document.querySelectorAll('#sidebar .side-dropdown');
const sidebar = document.getElementById('sidebar');

// Fungsi untuk menyimpan status dropdown ke localStorage
function saveDropdownState() {
    const activeDropdowns = [];
    allDropdown.forEach((item, index) => {
        const a = item.parentElement.querySelector('a:first-child');
        if (a.classList.contains('active')) {
            activeDropdowns.push(index); // Simpan index dropdown yang aktif
        }
    });
    localStorage.setItem('activeDropdowns', JSON.stringify(activeDropdowns)); // Simpan di localStorage
}

// Fungsi untuk mengembalikan state dropdown dari localStorage
function loadDropdownState() {
    const activeDropdowns = JSON.parse(localStorage.getItem('activeDropdowns')) || [];
    activeDropdowns.forEach(index => {
        const item = allDropdown[index];
        const a = item.parentElement.querySelector('a:first-child');
        a.classList.add('active');
        item.classList.add('show');
    });
}

// Panggil fungsi loadDropdownState untuk membuka dropdown yang aktif saat refresh
loadDropdownState();

// Event listener untuk dropdown click
allDropdown.forEach(item => {
    const a = item.parentElement.querySelector('a:first-child');
    a.addEventListener('click', function (e) {
        e.preventDefault();

        // Toggle dropdown
        if (this.classList.contains('active')) {
            this.classList.remove('active');
            item.classList.remove('show');
        } else {
            allDropdown.forEach(i => {
                const aLink = i.parentElement.querySelector('a:first-child');
                aLink.classList.remove('active');
                i.classList.remove('show');
            });
            this.classList.add('active');
            item.classList.add('show');
        }

        // Simpan status dropdown ke localStorage setelah perubahan
        saveDropdownState();
    });

    // Event listener untuk item menu di dalam dropdown
    const dropdownLinks = item.querySelectorAll('a');
    dropdownLinks.forEach(link => {
        link.addEventListener('click', () => {
            // Simpan status dropdown ketika link di dalam dropdown diklik
            saveDropdownState();
        });
    });
});

// Event listener untuk menu utama di sidebar
const sideMenuLinks = document.querySelectorAll('#sidebar .side-menu > li > a');
const currentUrl = window.location.href;

sideMenuLinks.forEach(link => {
    // Periksa apakah menu yang di-klik sesuai dengan URL saat ini
    if (link.href === currentUrl) {
        link.classList.add('active');
    }

    // Tambahkan event listener untuk menghapus localStorage ketika menu utama diklik
    link.addEventListener('click', function() {
        // Hapus localStorage yang menyimpan status dropdown
        localStorage.removeItem('activeDropdowns');
    });
});

// SIDEBAR COLLAPSE
const toggleSidebar = document.querySelector('nav .toggle-sidebar');
const allSideDivider = document.querySelectorAll('#sidebar .divider');

toggleSidebar.addEventListener('click', function () {
    sidebar.classList.toggle('hide');

    if (sidebar.classList.contains('hide')) {
        allSideDivider.forEach(item => {
            item.textContent = '-';
        });

        // Sembunyikan semua dropdown tetapi tetap menjaga status active pada parent
        allDropdown.forEach(item => {
            const a = item.parentElement.querySelector('a:first-child');
            item.classList.remove('show'); // Sembunyikan dropdown

            // Pastikan item parent tetap aktif jika ada
            if (!a.classList.contains('active')) {
                a.classList.remove('active'); // Hanya hapus jika tidak aktif
            }
        });
    } else {
        allSideDivider.forEach(item => {
            item.textContent = item.dataset.text;
        });
        loadDropdownState(); // Kembalikan dropdown yang aktif
    }
});

// Mengatur event listener untuk mouseleave pada sidebar
sidebar.addEventListener('mouseleave', function () {
    if (this.classList.contains('hide')) {
        allDropdown.forEach(item => {
            const a = item.parentElement.querySelector('a:first-child');
            a.classList.remove('active');
            item.classList.remove('show');
        });
        allSideDivider.forEach(item => {
            item.textContent = '-';
        });
    }
});

// Mengatur event listener untuk mouseenter pada sidebar
sidebar.addEventListener('mouseenter', function () {
    if (this.classList.contains('hide')) {
        allSideDivider.forEach(item => {
            item.textContent = item.dataset.text;
        });
        loadDropdownState(); // Kembalikan dropdown yang aktif
    }
});







// PROFILE DROPDOWN
const profile = document.querySelector('nav .profile');
const imgProfile = profile.querySelector('img');
const dropdownProfile = profile.querySelector('.profile-link');

imgProfile.addEventListener('click', function () {
	dropdownProfile.classList.toggle('show');
})




// MENU
const allMenu = document.querySelectorAll('main .content-data .head .menu');

allMenu.forEach(item=> {
	const icon = item.querySelector('.icon');
	const menuLink = item.querySelector('.menu-link');

	icon.addEventListener('click', function () {
		menuLink.classList.toggle('show');
	})
})



window.addEventListener('click', function (e) {
	if(e.target !== imgProfile) {
		if(e.target !== dropdownProfile) {
			if(dropdownProfile.classList.contains('show')) {
				dropdownProfile.classList.remove('show');
			}
		}
	}

	allMenu.forEach(item=> {
		const icon = item.querySelector('.icon');
		const menuLink = item.querySelector('.menu-link');

		if(e.target !== icon) {
			if(e.target !== menuLink) {
				if (menuLink.classList.contains('show')) {
					menuLink.classList.remove('show')
				}
			}
		}
	})
})





// PROGRESSBAR
const allProgress = document.querySelectorAll('main .card .progress');

allProgress.forEach(item=> {
	item.style.setProperty('--value', item.dataset.value)
})






// APEXCHART
var options = {
  series: [{
  name: 'series1',
  data: [31, 40, 28, 51, 42, 109, 100]
}, {
  name: 'series2',
  data: [11, 32, 45, 32, 34, 52, 41]
}],
  chart: {
  height: 350,
  type: 'area'
},
dataLabels: {
  enabled: false
},
stroke: {
  curve: 'smooth'
},
xaxis: {
  type: 'datetime',
  categories: ["2018-09-19T00:00:00.000Z", "2018-09-19T01:30:00.000Z", "2018-09-19T02:30:00.000Z", "2018-09-19T03:30:00.000Z", "2018-09-19T04:30:00.000Z", "2018-09-19T05:30:00.000Z", "2018-09-19T06:30:00.000Z"]
},
tooltip: {
  x: {
    format: 'dd/MM/yy HH:mm'
  },
},
};

var chart = new ApexCharts(document.querySelector("#chart"), options);
chart.render();