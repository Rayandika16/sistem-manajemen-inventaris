    <nav class="sb-topnav navbar navbar-expand navbar-light bg-light">
        <a class="navbar-brand" href="?page=home">Hamparan Artha Citra</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
        
        <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'head'])): ?>
        <!-- Notifikasi Navbar -->
        <div class="ml-auto mr-0 mr-md-3 my-2 my-md-0">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button" data-toggle="dropdown">
                    <i class="fas fa-bell"></i>
                    <span id="notif-count" class="badge badge-danger position-absolute top-0 start-100 translate-middle">0</span>
                </a>

                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notificationDropdown" id="notif-dropdown">
                    <h6 class="dropdown-header">Notifikasi</h6>
                    <div id="notif-list">
                        <div class="dropdown-item text-center small text-gray-500">Memuat notifikasi...</div>
                    </div>
                    <a class="dropdown-item text-center small text-gray-500" href="?page=inbox">Lihat Semua Notifikasi</a>
                </div>
            </div>
        </div>

        <script>
            function loadNotifications() {
                fetch("get_notifikasi.php")
                    .then(res => res.json())
                    .then(data => {
                        const notifCount = document.getElementById("notif-count");
                        const notifList = document.getElementById("notif-list");

                        const jumlah = data.count;
                        notifCount.textContent = jumlah > 9 ? "9+" : jumlah;
                        notifCount.style.display = jumlah > 0 ? "inline-block" : "none";

                        notifList.innerHTML = "";

                        if (jumlah === 0) {
                            notifList.innerHTML = '<div class="dropdown-item text-center small text-gray-500">Tidak ada notifikasi baru</div>';
                            return;
                        }

                        data.items.slice(0, 5).forEach(item => {
                            const a = document.createElement("a");
                            a.className = "dropdown-item";
                            a.href = item.jenis === 'masuk' ? '?page=inboxmasuk' : '?page=inboxkeluar';
                            const label = item.jenis === 'masuk' ? 'Barang Masuk' : 'Barang Keluar';
                            const iconColor = item.jenis === 'masuk' ? 'text-success' : 'text-danger';

                            a.innerHTML = `
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-box fa-fw ${iconColor}"></i>
                                    </div>
                                    <div>
                                        <div><strong>${label}</strong></div>
                                        <span class="small text-gray-500">Tanggal: ${item.tanggal}</span>
                                        <div>${item.nama_barang}</div>
                                        <div>Jumlah: (${item.jumlah})</div>
                                    </div>
                                </div>
                            `;
                            notifList.appendChild(a);
                        });
                    })
                    .catch(err => console.error("Error loading notifications:", err));
            }

            loadNotifications();
            setInterval(loadNotifications, 5000);
        </script>
        <?php endif; ?>
    </nav>
