// assets/js/script.js

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. STAGGERED FADE-IN ANIMATION
    const animatedElements = document.querySelectorAll('.card, .table tbody tr, .alert');
    animatedElements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(15px)';
        setTimeout(() => {
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, 80 * index);
    });

    // 2. SIDEBAR HOVER INTERACTION
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    sidebarLinks.forEach(link => {
        if (!link.classList.contains('active')) {
            link.style.transition = 'all 0.3s ease';
            link.addEventListener('mouseenter', () => {
                link.style.transform = 'translateX(6px)';
            });
            link.addEventListener('mouseleave', () => {
                link.style.transform = 'translateX(0)';
            });
        }
    });

    // 3. SMOOTH DISMISS UNTUK ALERT
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                bsAlert.close();
            }, 500);
        }, 4000);
    });

    // 4. KONFIRMASI LOGOUT
    const logoutBtn = document.querySelector('a[href*="logout"]');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const isConfirm = confirm('Apakah Anda yakin ingin keluar? Semua perubahan akan disimpan otomatis');
            if (isConfirm) {
                window.location.href = this.href;
            }
        });
    }

    // 5. INISIALISASI CANVAS TANDA TANGAN (SIGNATURE PAD)
    const canvas = document.getElementById('signaturePad');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let isDrawing = false;

        const getCoordinates = (e) => {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            
            if (e.touches && e.touches.length > 0) {
                return {
                    x: (e.touches[0].clientX - rect.left) * scaleX,
                    y: (e.touches[0].clientY - rect.top) * scaleY
                };
            } else {
                return {
                    x: (e.clientX - rect.left) * scaleX,
                    y: (e.clientY - rect.top) * scaleY
                };
            }
        };

        const startDrawing = (e) => {
            isDrawing = true;
            const pos = getCoordinates(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        };

        const draw = (e) => {
            if (!isDrawing) return;
            if (e.type.includes('touch')) e.preventDefault(); 
            
            const pos = getCoordinates(e);
            ctx.lineWidth = 2.5;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#000000';
            
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        };

        const stopDrawing = () => {
            isDrawing = false;
        };

        // Desktop
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);

        // Mobile/Tablet
        canvas.addEventListener('touchstart', startDrawing, {passive: false});
        canvas.addEventListener('touchmove', draw, {passive: false});
        canvas.addEventListener('touchend', stopDrawing);

        // Clear Canvas
        document.getElementById('clearSignature').addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });
    }

    // 6. INISIALISASI DATATABLES & EXPORT BUTTONS DENGAN TTD
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        $('.table').DataTable({
            dom: '<"row align-items-center mb-3"<"col-md-6"B><"col-md-6 d-flex justify-content-md-end"f>>rt<"row align-items-center mt-3"<"col-md-6"i><"col-md-6 d-flex justify-content-md-end"p>>',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="bi bi-file-earmark-excel me-1"></i> Excel',
                    className: 'btn btn-success btn-sm border-0 shadow-sm me-2',
                    title: 'Manifest Ekspor WMS Sukabumi'
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="bi bi-file-earmark-pdf me-1"></i> PDF + TTD',
                    className: 'btn btn-danger btn-sm border-0 shadow-sm',
                    title: 'Manifest Ekspor WMS Sukabumi',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    customize: function (doc) {
                        const sigCanvas = document.getElementById('signaturePad');
                        if (sigCanvas) {
                            const blankCanvas = document.createElement('canvas');
                            blankCanvas.width = sigCanvas.width;
                            blankCanvas.height = sigCanvas.height;
                            
                            if (sigCanvas.toDataURL() !== blankCanvas.toDataURL()) {
                                const imgData = sigCanvas.toDataURL('image/png');
                                
                                doc.content.push({
                                    margin: [0, 30, 50, 10], 
                                    alignment: 'right',
                                    text: 'Sukabumi, ' + new Date().toLocaleDateString('id-ID')
                                });
                                doc.content.push({
                                    margin: [0, 0, 50, 0],
                                    alignment: 'right',
                                    text: 'Penanggung Jawab Gudang,'
                                });
                                doc.content.push({
                                    margin: [0, 10, 40, 0],
                                    alignment: 'right',
                                    image: imgData,
                                    width: 150
                                });
                            }
                        }
                    }
                }
            ],
            language: { 
                search: "", 
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data yang tersedia",
                infoFiltered: "(difilter dari _MAX_ total data)",
                zeroRecords: "Pencarian tidak ditemukan",
                paginate: {
                    next: "Selanjutnya »",
                    previous: "« Sebelumnya"
                }
            },
            ordering: true,
            pageLength: 10,
            responsive: true
        });
    }

});