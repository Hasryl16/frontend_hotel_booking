// =============================================
// script.js - Admin Panel JavaScript
// =============================================

(function() {
    'use strict';
    
    console.log('🔄 script.js loading...');

    // ===== MODAL FUNCTIONS =====
    window.openModal = function(modalId) {
        console.log('openModal called:', modalId);
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
        } else {
            console.error('Modal not found:', modalId);
        }
    };

    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
        }
    };

// Close modal saat klik di luar modal
window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('show');
    }
});

    // ===== EDIT USER =====
    window.editUser = function(userId, name, email, role) {
        console.log('editUser called:', userId);
        document.getElementById('edit_user_id').value = userId;
        document.getElementById('edit_user_id_display').value = userId;
        document.getElementById('edit_user_name').value = name;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('edit_user_role').value = role;

        window.openModal('editUserModal');
    };

    // ===== EDIT HOTEL =====
    window.editHotel = function(hotelId, hotelName, address, phoneNo, email, starRating, addOn, imageUrl) {
        console.log('✅ editHotel called with:', {hotelId, hotelName, address, phoneNo, email, starRating, addOn, imageUrl});
        
        try {
            document.getElementById('edit_hotel_id').value = hotelId;
            document.getElementById('edit_hotel_id_display').value = hotelId;
            document.getElementById('edit_hotel_name').value = hotelName;
            document.getElementById('edit_hotel_address').value = address;
            document.getElementById('edit_hotel_phone').value = phoneNo;
            document.getElementById('edit_hotel_email').value = email;
            document.getElementById('edit_hotel_rating').value = starRating;
            document.getElementById('edit_hotel_addon').value = addOn;
            document.getElementById('edit_hotel_image').value = imageUrl;

            window.openModal('editHotelModal');
        } catch (error) {
            console.error('Error in editHotel:', error);
            alert('Terjadi kesalahan: ' + error.message);
        }
    };

    // ===== EDIT HOTEL FROM DATA ATTRIBUTE =====
    window.editHotelFromData = function(button) {
        console.log('✅ editHotelFromData called');
        
        try {
            const hotelData = JSON.parse(button.getAttribute('data-hotel'));
            console.log('Hotel data:', hotelData);
            
            document.getElementById('edit_hotel_id').value = hotelData.hotelId || '';
            document.getElementById('edit_hotel_id_display').value = hotelData.hotelId || '';
            document.getElementById('edit_hotel_name').value = hotelData.hotelName || '';
            document.getElementById('edit_hotel_address').value = hotelData.address || '';
            document.getElementById('edit_hotel_phone').value = hotelData.phoneNo || '';
            document.getElementById('edit_hotel_email').value = hotelData.email || '';
            document.getElementById('edit_hotel_rating').value = hotelData.starRating || '';
            document.getElementById('edit_hotel_addon').value = hotelData.addOn || '';
            document.getElementById('edit_hotel_image').value = hotelData.imageUrl || '';

            window.openModal('editHotelModal');
        } catch (error) {
            console.error('Error in editHotelFromData:', error);
            alert('Terjadi kesalahan: ' + error.message);
        }
    };

    // ===== EDIT ROOM =====
    window.editRoom = function(roomId, hotelId, roomType, price, availability, description, imageUrl) {
        console.log('✅ editRoom called with:', {roomId, hotelId, roomType, price, availability, description, imageUrl});
        
        try {
            document.getElementById('edit_room_id').value = roomId;
            document.getElementById('edit_room_id_display').value = roomId;
            document.getElementById('edit_room_hotel_id').value = hotelId;
            document.getElementById('edit_room_type').value = roomType;
            document.getElementById('edit_room_price').value = price;
            document.getElementById('edit_room_availability').checked = (availability === 'true' || availability === true || availability === 1);
            document.getElementById('edit_room_description').value = description;
            document.getElementById('edit_room_image').value = imageUrl;

            window.openModal('editRoomModal');
        } catch (error) {
            console.error('Error in editRoom:', error);
            alert('Terjadi kesalahan: ' + error.message);
        }
    };

    // ===== EDIT ROOM FROM DATA ATTRIBUTE =====
    window.editRoomFromData = function(button) {
        console.log('✅ editRoomFromData called');
        
        try {
            const roomData = JSON.parse(button.getAttribute('data-room'));
            console.log('Room data:', roomData);
            
            document.getElementById('edit_room_id').value = roomData.roomId || '';
            document.getElementById('edit_room_id_display').value = roomData.roomId || '';
            document.getElementById('edit_room_hotel_id').value = roomData.hotelId || '';
            document.getElementById('edit_room_type').value = roomData.roomType || '';
            document.getElementById('edit_room_price').value = roomData.price || 0;
            document.getElementById('edit_room_availability').checked = roomData.availability || false;
            document.getElementById('edit_room_description').value = roomData.description || '';
            document.getElementById('edit_room_image').value = roomData.imageUrl || '';

            window.openModal('editRoomModal');
        } catch (error) {
            console.error('Error in editRoomFromData:', error);
            alert('Terjadi kesalahan: ' + error.message);
        }
    };

    // ===== DETAIL BOOKING =====
    window.detailBooking = function(bookingId, name, hotel, roomId, checkIn, checkOut, status, notes) {
        document.getElementById('detail_booking_id').textContent = bookingId;
        document.getElementById('detail_booking_name').textContent = name;
        document.getElementById('detail_booking_hotel').textContent = hotel;
        document.getElementById('detail_booking_room').textContent = roomId;
        document.getElementById('detail_booking_checkin').textContent = checkIn;
        document.getElementById('detail_booking_checkout').textContent = checkOut;

        // Format status badge
        let statusBadge = '';
        if (status === 'confirmed') {
            statusBadge = '<span class="badge confirmed">Confirmed</span>';
        } else if (status === 'pending') {
            statusBadge = '<span class="badge pending">Pending</span>';
        } else {
            statusBadge = '<span class="badge delete">Cancelled</span>';
        }
        document.getElementById('detail_booking_status').innerHTML = statusBadge;
        document.getElementById('detail_booking_notes').textContent = notes || '-';

        window.openModal('detailBookingModal');
    };

    // ===== DETAIL PAYMENT =====
    window.detailPayment = function(paymentId, bookingId, amount, method, date, status) {
        document.getElementById('detail_payment_id').textContent = paymentId;
        document.getElementById('detail_payment_booking_id').textContent = bookingId;
        document.getElementById('detail_payment_amount').textContent = 'Rp ' + parseInt(amount).toLocaleString('id-ID');

        // Format payment method
        const methods = {
            'credit_card': 'Kartu Kredit',
            'debit_card': 'Kartu Debit',
            'cash': 'Tunai',
            'transfer': 'Transfer'
        };
        document.getElementById('detail_payment_method').textContent = methods[method] || method;
        document.getElementById('detail_payment_date').textContent = date;

        // Format status badge
        let statusBadge = '';
        if (status === 'paid') {
            statusBadge = '<span class="badge confirmed">Sudah Bayar</span>';
        } else if (status === 'unpaid') {
            statusBadge = '<span class="badge pending">Belum Bayar</span>';
        } else {
            statusBadge = '<span class="badge delete">Refund</span>';
        }
        document.getElementById('detail_payment_status').innerHTML = statusBadge;

        window.openModal('detailPaymentModal');
    };

    window.confirmLogout = function(e) {
        e.preventDefault();

        if (confirm('Apakah Anda yakin ingin logout?\n\nAnda akan kembali ke halaman login.')) {
            window.location.href = '?action=logout';
        }
    };

    window.toggleSidebar = function() {
        const sidebar = document.getElementById('sidebar');
        const container = document.querySelector('.container');

        sidebar.classList.toggle('collapsed');
        container.classList.toggle('sidebar-collapsed');

        // Simpan state ke localStorage (opsional)
        const isCollapsed = sidebar.classList.contains('collapsed');
        localStorage.setItem('sidebarCollapsed', isCollapsed);
    };

    // ===== DELETE CONFIRMATION =====
    window.confirmDelete = function(type) {
        return confirm(`Apakah Anda yakin ingin menghapus ${type} ini?`);
    };

    // ===== CANCEL BOOKING CONFIRMATION =====
    window.confirmCancel = function(bookingId) {
        return confirm(`Batalkan booking ${bookingId}? Tindakan ini tidak dapat dibatalkan.`);
    };

    // ===== UPDATE PAYMENT STATUS =====
    window.confirmPaymentUpdate = function() {
        return confirm('Update status pembayaran?');
    };

    // ===== FORMAT RUPIAH =====
    window.formatRupiah = function(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    };

    // ===== TABLE FILTER (UNTUK FUTURE USE) =====
    window.filterTable = function(tableId, keyword) {
        const table = document.getElementById(tableId);
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            let match = false;

            for (let j = 0; j < cells.length; j++) {
                if (cells[j].textContent.toLowerCase().includes(keyword.toLowerCase())) {
                    match = true;
                    break;
                }
            }

            rows[i].style.display = match ? '' : 'none';
        }
    };

    // ===== EXPORT TABLE TO CSV (FUTURE USE) =====
    window.exportTableToCSV = function(filename) {
        const csv = [];
        const tables = document.querySelectorAll('table');

        tables.forEach(table => {
            const rows = table.querySelectorAll('tr');

            rows.forEach(row => {
                const cells = row.querySelectorAll('td, th');
                const rowData = [];

                cells.forEach(cell => {
                    rowData.push('"' + cell.textContent.trim() + '"');
                });

                csv.push(rowData.join(','));
            });
        });

        // Create blob dan download
        const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv.join('\n'));
        const link = document.createElement('a');
        link.setAttribute('href', csvContent);
        link.setAttribute('download', filename || 'export.csv');
        link.click();
    };

    // ===== PRINT PAGE =====
    window.printPage = function() {
        window.print();
    };

    // ===== CLEAR SEARCH =====
    window.clearSearch = function() {
        const currentPage = new URLSearchParams(window.location.search).get('page') || 'dashboard';
        window.location.href = `?page=${currentPage}`;
    };

// ===== LOAD SIDEBAR STATE & INITIALIZE =====
document.addEventListener('DOMContentLoaded', function() {
    // Check if sidebar was collapsed sebelumnya
    const wasCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

    if (wasCollapsed) {
        const sidebar = document.getElementById('sidebar');
        const container = document.querySelector('.container');
        if (sidebar) sidebar.classList.add('collapsed');
        if (container) container.classList.add('sidebar-collapsed');
    }

    console.log('✅ Admin Panel initialized');
});

// ===== SEARCH FORM SUBMISSION =====
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="search"]');
            const keyword = searchInput.value.trim();

            // Validasi: minimal 1 karakter
            if (keyword.length === 0) {
                e.preventDefault();
                alert('Masukkan keyword pencarian!');
                return false;
            }
        });
    }
});

// ===== NOTIFICATION AUTO HIDE =====
document.addEventListener('DOMContentLoaded', function() {
    const notifications = document.querySelectorAll('.notification');

    notifications.forEach(notification => {
        // Auto hide notification setelah 5 detik
        setTimeout(function() {
            notification.style.transition = 'opacity 0.3s ease';
            notification.style.opacity = '0';

            // Remove dari DOM setelah animasi selesai
            setTimeout(function() {
                notification.remove();
            }, 300);
        }, 5000);
    });
});

// ===== KEYBOARD SHORTCUTS =====
document.addEventListener('keydown', function(e) {
    // Alt + S: Focus search input
    if (e.altKey && e.key === 's') {
        e.preventDefault();
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    }

    // Alt + T: Toggle sidebar
    if (e.altKey && e.key === 't') {
        e.preventDefault();
        toggleSidebar();
    }
});

// ===== PAGE READY INDICATOR =====
window.addEventListener('load', function() {
    console.log('✅ All resources loaded');
    document.body.style.opacity = '1';
});

    console.log('✅ script.js loaded successfully');
    console.log('✅ editHotel defined:', typeof window.editHotel);
    console.log('✅ editRoom defined:', typeof window.editRoom);
    console.log('✅ editUser defined:', typeof window.editUser);
    
})(); // End of IIFE