document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const statusFilter = document.getElementById('statusFilter');
    const resetBtn = document.getElementById('resetBtn');
    const roomCards = document.querySelectorAll('.room-card');
    const roomCount = document.getElementById('roomCount');
    const emptyState = document.getElementById('emptyState');

    if (searchInput && categoryFilter && statusFilter) {
        function filterRooms() {
            const keyword = searchInput.value.toLowerCase().trim();
            const selectedCategory = categoryFilter.value;
            const selectedStatus = statusFilter.value;
            let visibleCount = 0;

            roomCards.forEach(card => {
                const nama = card.getAttribute('data-nama');
                const gedung = card.getAttribute('data-gedung');
                const kategori = card.getAttribute('data-kategori');
                const status = card.getAttribute('data-status');

                const matchesKeyword = nama.includes(keyword) || gedung.includes(keyword);
                const matchesCategory = selectedCategory === 'all' || kategori === selectedCategory;
                const matchesStatus = selectedStatus === 'all' || status === selectedStatus;

                if (matchesKeyword && matchesCategory && matchesStatus) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            roomCount.textContent = `Menampilkan ${visibleCount} ruangan`;
            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        searchInput.addEventListener('input', filterRooms);
        categoryFilter.addEventListener('change', filterRooms);
        statusFilter.addEventListener('change', filterRooms);

        resetBtn.addEventListener('click', () => {
            searchInput.value = '';
            categoryFilter.value = 'all';
            statusFilter.value = 'all';
            filterRooms();
        });
    }
});

const modal = document.getElementById('bookingModal');

function openBookingModal(roomId, roomInfo) {
    document.getElementById('modalRoomId').value = roomId;
    document.getElementById('modalRoomTitle').textContent = roomInfo;
    modal.style.display = 'flex';
}

function closeBookingModal() {
    modal.style.display = 'none';
}

window.onclick = function(event) {
    if (event.target === modal) {
        closeBookingModal();
    }
};
