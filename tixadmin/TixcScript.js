const userSession = localStorage.getItem('userSession');
if (!userSession) {
    window.location.href = 'login.php';
}

const DEFAULT_STATE = {
    activePage: "dashboard",
    reservationsPage: 1,
    pageSize: 6,
    profile: {
        fullName: "PERI VALERO",
        email: "PERIWOOFWOOF@GMAIL.COM",
        phone: "+63 915 487 6344",
        dob: "NOVEMBER 14, 2045",
        gender: "MALE",
        country: "PHILIPPINES",
        city: "QUEZON CITY, METRO MANILA",
        postal: "1100",
        avatar: "img/peri.jpg",
    },
    reservations: [],
    transactions: [],
    customers: []
};

const state = JSON.parse(localStorage.getItem('tixc_state')) || DEFAULT_STATE;
function saveState() { localStorage.setItem('tixc_state', JSON.stringify(state)); }

let currentEditingMovieId = null;

function handleAvatarChange(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
        const base64Image = event.target.result;

        const targetImg = document.querySelector(".avatar-wrapper img");
        if (targetImg) targetImg.src = base64Image;

        state.profile.avatar = base64Image;
        saveState();

        if (typeof showToast === "function") showToast("Profile picture updated!");
    };
    reader.readAsDataURL(file);
}

async function loadPage(page) {
    const contentArea = document.getElementById("main-content");
    if (!contentArea) return;

    contentArea.innerHTML = '<div class="loader-placeholder">LOADING...</div>';

    try {
        const response = await fetch(`pages/${page}.php`);
        if (!response.ok) throw new Error('Page not found');
        const html = await response.text();

        contentArea.innerHTML = html;

        if (page === 'dashboard') {
            setTimeout(refreshDashboardStats, 100);
            refreshDashboardStats();
        } else if (page === 'manage-movies') {
            renderMovies();

            const addScheduleBtn = document.getElementById('addNewScheduleBtnAdd');
            if (addScheduleBtn) {
                addScheduleBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    addScheduleDateGroup('add');
                });
            }

        } else if (page === 'customers') {
            try {
                const response = await fetch('pages/get_customers.php');
                const resData = await response.json();
                if (resData.status === 'success') {
                    state.customers = resData.data;
                    saveState();
                    renderCustomers();
                    document.getElementById("customerSearch")?.addEventListener("input", renderCustomers);
                    document.getElementById("customerStatusFilter")?.addEventListener("change", renderCustomers);
                }
            } catch (err) { console.error("Customers Error:", err); }

        } else if (page === 'reservations') {
            try {
                const response = await fetch('pages/get_reservations.php');
                const resData = await response.json();

                if (resData.status === 'success') {
                    state.reservations = resData.data;
                    state.reservationsPage = 1;
                    saveState();
                    renderReservationCards();
                    populateYearDropdown();
                    document.getElementById("reservationSearch")?.addEventListener("input", renderReservationCards);
                    document.getElementById("reservationFilter")?.addEventListener("change", renderReservationCards);
                    document.getElementById("filterMonth")?.addEventListener("change", renderReservationCards);
                    document.getElementById("filterYear")?.addEventListener("change", renderReservationCards);
                }
            } catch (err) { console.error("Reservations Error:", err); }

        } else if (page === 'account') {
            initProfileUI();
            document.getElementById("accountFileInput")?.addEventListener("change", handleAvatarChange);

        } else if (page === 'transactions') {
            try {
                const response = await fetch('pages/get_transactions.php');
                const resData = await response.json();
                if (resData.status === 'success') {
                    state.transactions = resData.data;
                    saveState();
                    renderTransactions();
                    document.getElementById("txnSearch")?.addEventListener("input", renderTransactions);
                    document.getElementById("txnFilter")?.addEventListener("change", renderTransactions);
                }
            } catch (err) { console.error("Transactions Error:", err); }
        }

        setActiveNav(page);
        state.activePage = page;
        saveState();

    } catch (err) {
        contentArea.innerHTML = `<div class="loader-placeholder" style="color:red">Error: ${err.message}</div>`;
    }
}

function setActiveNav(page) {
    document.querySelectorAll(".nav-item, .sub-item").forEach((el) => {
        el.classList.toggle("active", el.dataset.page === page);
    });
}

document.addEventListener('click', (e) => {
    const menuBtn = e.target.closest('#menuBtn');
    if (!menuBtn) return;

    const sidebar = document.getElementById('sidebar');
    const app = document.querySelector('.app');
    const backdrop = document.getElementById('backdrop');

    if (window.innerWidth <= 860) {
        sidebar.classList.toggle('open');
        backdrop.classList.toggle('show');
    } else {
        app.classList.toggle('sidebar-closed');
    }
});

document.getElementById('backdrop')?.addEventListener('click', () => {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    sidebar.classList.remove('open');
    backdrop.classList.remove('show');
});

document.querySelectorAll("[data-page]").forEach((item) => {
    item.addEventListener("click", () => {
        const targetPage = item.dataset.page;
        loadPage(targetPage);

        if (window.innerWidth <= 860) {
            document.getElementById("sidebar")?.classList.remove("open");
            document.getElementById("backdrop")?.classList.remove("show");
        }
    });
});

function handleFileButton(buttonId, inputId, textId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    const label = document.getElementById(textId);

    if (!button || !input || !label) return;

    const newButton = button.cloneNode(true);
    button.parentNode.replaceChild(newButton, button);

    newButton.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        input.click();
    });

    input.addEventListener("change", () => {
        label.textContent = input.files[0] ? input.files[0].name : "NO FILE SELECTED";
    });
}

function renderMovies() {
    const moviesGrid = document.getElementById("moviesGrid");
    if (!moviesGrid) return;

    document.querySelectorAll(".edit-movie-btn").forEach(btn => {
        btn.addEventListener("click", async (e) => {
            e.preventDefault();
            const button = e.target.closest(".edit-movie-btn");
            const movieData = JSON.parse(button.dataset.movieJson);
            currentEditingMovieId = movieData.id;

            document.getElementById("editMovieId").value = movieData.id;

            const form = document.getElementById("movieForm");
            if (form) {
                form.querySelector("input[name='title']").value = movieData.title || "";
                form.querySelector("textarea[name='description']").value = movieData.synopsis || "";
                form.querySelector("input[name='genre']").value = movieData.genre || "";
                form.querySelector("input[name='duration']").value = movieData.runtime_minutes || "";

                if (movieData.release_date) {
                    const dateInput = form.querySelector("input[name='releaseDate']");
                    if (dateInput) {
                        dateInput.value = movieData.release_date;
                    }
                }
            }

            const editContainer = document.getElementById('scheduleContainerEdit');
            if (editContainer) {
                editContainer.innerHTML = '<div class="text-tix-red" style="padding: 10px;">LOADING SCHEDULES...</div>';
                try {
                    const response = await fetch(`pages/get_schedules.php?movie_id=${movieData.id}`);
                    const schedules = await response.json();
                    editContainer.innerHTML = '';
                    for (const date in schedules) {
                        addScheduleDateGroup('edit', date, schedules[date]);
                    }
                } catch (err) {
                    editContainer.innerHTML = '<div style="color: red;">Failed to load schedules.</div>';
                }
            }
            editMovieModal.classList.add("active");
            document.body.style.overflow = "hidden";
        });
    });

    const addBtn = document.getElementById("addMovieBtnCard");
    if (addBtn) {
        addBtn.addEventListener("click", () => {
            openAddMovieModal();
        });
    }
}

function renderCustomers() {
    const body = document.getElementById("customerBody");
    const searchInput = document.getElementById("customerSearch");
    const statusFilter = document.getElementById("customerStatusFilter");

    if (!body || !state.customers) return;

    const searchTerm = searchInput ? searchInput.value.toLowerCase() : "";
    const filterVal = statusFilter ? statusFilter.value : "All";

    const filtered = state.customers.filter(c => {
        const fullName = `${c.first_name} ${c.last_name}`.toLowerCase();
        const email = (c.email || "").toLowerCase();
        const status = c.status || "Active";

        const matchesSearch = fullName.includes(searchTerm) || email.includes(searchTerm);
        const matchesStatus = (filterVal === "All") || (status.toLowerCase() === filterVal.toLowerCase());

        return matchesSearch && matchesStatus;
    });

    if (filtered.length === 0) {
        body.innerHTML = `<tr><td colspan="4" style="text-align:center; padding:40px; color:#666;">
            No customers found matching these criteria.
        </td></tr>`;
        return;
    }

    body.innerHTML = filtered.map(c => {
        let rawStatus = c.status ? c.status.toLowerCase().trim() : 'inactive';

        if (rawStatus === '1') rawStatus = 'active';
        if (rawStatus === '0') rawStatus = 'inactive';

        return `
            <tr>
                <td style="font-weight: bold;">${(c.first_name || 'N/A').toUpperCase()}</td>
                <td style="font-weight: bold;">${(c.last_name || 'N/A').toUpperCase()}</td>
                <td style="color: #aaa;">${c.email}</td>
                <td>
                    <span class="status-tag ${rawStatus}">
                        ● ${(c.status == '1' || rawStatus === 'active') ? 'ACTIVE' : 'INACTIVE'}
                    </span>
                </td>
            </tr>
        `;
    }).join("");
}

window.addEventListener('DOMContentLoaded', () => {
    loadPage(state.activePage || 'dashboard');
});

function logout() {
    if (confirm('Are you sure you want to logout?')) {
        localStorage.removeItem('userSession');
        window.location.href = 'login.php';
    }
}
document.getElementById('logoutBtn')?.addEventListener('click', logout);

function renderTransactions() {
    const body = document.getElementById("txnBody");
    if (!body || !state.transactions) return;

    const searchVal = document.getElementById("txnSearch")?.value.toLowerCase() || "";
    const filterVal = document.getElementById("txnFilter")?.value || "All";

    const filtered = state.transactions.filter(t => {
        const matchesSearch = t.ticket_id.toLowerCase().includes(searchVal) ||
            t.customer.toLowerCase().includes(searchVal);
        const matchesFilter = filterVal === "All" || t.status === filterVal;
        return matchesSearch && matchesFilter;
    });

    if (filtered.length === 0) {
        body.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:20px;">No transactions found.</td></tr>`;
        return;
    }

    body.innerHTML = filtered.map(t => `
        <tr>
            <td style="font-weight:bold;">${t.ticket_id}</td>
            <td>${t.customer}</td>
            <td>${t.date_time}</td>
            <td><span class="badge bg-secondary">${t.payment_method}</span></td>
            <td>${t.movie_name}</td>
            <td style="font-weight: bold;">₱${parseFloat(t.amount).toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
            <td>
                <span class="status-badge ${t.status === 'PAID' || t.status === 'CONFIRMED' ? 'status-confirmed' : 'status-pending'}">
                    ${t.status}
                </span>
            </td>
        </tr>
    `).join("");
}

function getPoster(movieTitle, dbPosterPath) {
    if (dbPosterPath) {
        return `../draft2/${dbPosterPath}`;
    }

    return "img/default-poster.jpg";
}

function renderReservationPagination(filteredCount) {
    const footer = document.querySelector('.reservation-footer');
    const total = filteredCount;
    const pageSize = state.pageSize;
    const page = state.reservationsPage;
    const maxPages = Math.ceil(total / pageSize) || 1;
    const startIdx = ((page - 1) * pageSize) + 1;
    const endIdx = Math.min(page * pageSize, total);

    footer.innerHTML = `
    <div class="reservation-pagination" style="display:flex;align-items:center;justify-content:flex-end;gap:18px;">
      <label style="font-size:14px;color:#aaa;">
        Rows per page:
        <input type="number" id="paginationPageSizeInput" value="${pageSize}" min="1" max="${total}" style="background:#242323;color:#fff;font-size:14px;border-radius:4px;padding:2px 8px;width:56px;margin-left:6px;">
      </label>
      <span style="font-size:14px;">${total === 0 ? "0" : `${startIdx}-${endIdx}`} of ${total}</span>
      <button id="paginationPrev" class="pager-btn" style="border:none;background:transparent;font-size:19px;color:${page > 1 ? '#a53a29' : '#555'};cursor:pointer;" ${page <= 1 ? "disabled" : ""}>&#x25C0;</button>
      <button id="paginationNext" class="pager-btn" style="border:none;background:transparent;font-size:19px;color:${page < maxPages ? '#a53a29' : '#555'};cursor:pointer;" ${page >= maxPages ? "disabled" : ""}>&#x25B6;</button>
    </div>
  `;

    const inputEl = document.getElementById("paginationPageSizeInput");
    inputEl?.addEventListener("change", (e) => {
        let value = parseInt(e.target.value, 10);
        if (isNaN(value) || value < 1) value = 1;
        if (value > total) value = total;
        state.pageSize = value;
        state.reservationsPage = 1;
        renderReservationCards();
    });

    document.getElementById("paginationPrev")?.addEventListener("click", () => {
        if (state.reservationsPage > 1) {
            state.reservationsPage--;
            renderReservationCards();
        }
    });
    document.getElementById("paginationNext")?.addEventListener("click", () => {
        if (state.reservationsPage < maxPages) {
            state.reservationsPage++;
            renderReservationCards();
        }
    });
}


// Function to open and populate the ticket
function openTicket(reservation) {
    if (!reservation) return;

    document.getElementById("ticketMovie").innerText = (reservation.movie || "N/A").toUpperCase();
    document.getElementById("ticketUser").innerText = (reservation.user || "N/A").toUpperCase();
    document.getElementById("ticketTime").innerText = reservation.startAt || "---";
    document.getElementById("ticketSeats").innerText = reservation.seats || "---";
    document.getElementById("ticketTotal").innerText = "P" + (reservation.total || "0");
    document.getElementById("ticketCinemaName").innerText = (reservation.cinema || "N/A").toUpperCase();
    document.getElementById("ticketID").innerText = "REFERENCE: " + (reservation.reference || "---");
    document.getElementById("cinemaEntered").innerText = (reservation.cinema || "N/A").toUpperCase();

    // Scan History
    const sStatus = document.getElementById("scanStatus");
    if (reservation.scan_time) {
        sStatus.innerHTML = `<div class="dot-green"></div><span>VALIDATED / SCANNED</span>`;
        document.getElementById("scanTime").innerText = reservation.scan_time;
        document.getElementById("validatedBy").innerText = reservation.staff_name || "Staff #1";
    } else {
        sStatus.innerHTML = `<div class="dot-green" style="background:#555"></div><span>NOT SCANNED YET</span>`;
        document.getElementById("scanTime").innerText = "---";
        document.getElementById("validatedBy").innerText = "---";
    }

    // QR Code
    const verifyURL = `http://10.100.201.119/tixadmin/verify.php?ref=${reservation.reference}`;
    document.getElementById("ticketQRCode").src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(verifyURL)}`;

    // Show Modal
    const modal = document.getElementById("ticketModal");
    if (modal) {
        modal.classList.add("active");
        modal.style.display = "flex";
        modal.style.visibility = "visible";
        document.body.style.overflow = "hidden";
    }
}

const closeTicketModal = () => {
    const modal = document.getElementById("ticketModal");
    if (modal) {
        modal.classList.remove("active");
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }
};

document.getElementById("ticketModalCloseBtn").onclick = closeTicketModal;
document.getElementById("ticketModalBackdrop").onclick = closeTicketModal;

function renderReservationCards() {
    const grid = document.getElementById("reservationGrid");
    const searchInput = document.getElementById("reservationSearch");
    const filterInput = document.getElementById("reservationFilter");

    const monthFilter = document.getElementById("filterMonth")?.value || "All";
    const yearFilter = document.getElementById("filterYear")?.value || "All";

    if (!grid || !searchInput || !filterInput) return;

    const search = searchInput.value.toLowerCase();
    const filterStatus = filterInput.value;

    let filtered = Array.isArray(state.reservations) ? [...state.reservations] : [];

    if (search) {
        filtered = filtered.filter(r =>
            r.movie.toLowerCase().includes(search) ||
            r.user.toLowerCase().includes(search)
        );
    }

    if (filterStatus !== "All") {
        filtered = filtered.filter(r => r.status.toUpperCase() === filterStatus.toUpperCase());
    }

    if (monthFilter !== "All") {
        const targetMonth = parseInt(monthFilter);
        filtered = filtered.filter(r => {
            const dbDate = new Date(r.startAt);
            return !isNaN(dbDate) && dbDate.getMonth() === targetMonth;
        });
    }

    if (yearFilter !== "All") {
        const targetYear = parseInt(yearFilter);
        filtered = filtered.filter(r => {
            const dbDate = new Date(r.startAt);
            return !isNaN(dbDate) && dbDate.getFullYear() === targetYear;
        });
    }

    const pageSize = state.pageSize || 6;
    const page = state.reservationsPage || 1;
    const paged = filtered.slice((page - 1) * pageSize, page * pageSize);

    if (paged.length === 0) {
        grid.innerHTML = `<div style="grid-column: 1/-1; text-align:center; padding: 50px; color: #666;">NO RESERVATIONS FOUND.</div>`;
    } else {
        grid.innerHTML = paged.map((reservation, index) => `
            <div class="reservation-card">
              <div class="res-card-top">
                <div class="res-card-poster">
                  <img src="${getPoster(reservation.movie, reservation.poster_path)}" alt="${reservation.movie}" />
                </div>
                <div class="res-card-content">
                  <div class="res-card-title">${reservation.movie}</div>
                  <div class="res-card-row">
                    <div class="res-card-detail">User: <span class="res-detail-value">${reservation.user}</span></div>
                    <div class="res-card-detail">Cinema: <span class="res-detail-value">${reservation.cinema}</span></div>
                  </div>
                  <div class="res-card-row">
                    <div class="res-card-detail">Start: <span class="res-detail-value">${reservation.startAt}</span></div>
                    <div class="res-card-detail">Seats: <span class="res-detail-value">${reservation.seats}</span></div>
                  </div>
                </div>
              </div>
              <div class="res-card-footer">
                <span class="res-status-badge ${(reservation.status || '').toLowerCase()}">● ${reservation.status}</span>
                <span class="res-price">₱${reservation.total}</span>
                <button class="res-action-btn" data-paged-index="${index}">View Ticket</button>
              </div>
            </div>
        `).join("");
    }

    renderReservationPagination(filtered.length);

    grid.querySelectorAll(".res-action-btn").forEach(btn => {
        btn.onclick = (e) => {
            const pagedIdx = e.target.getAttribute("data-paged-index");
            openTicket(paged[pagedIdx]);
        };
    });
}

function initReservationListeners() {
    document.getElementById("reservationSearch")?.addEventListener("input", renderReservationCards);
    document.getElementById("reservationFilter")?.addEventListener("change", renderReservationCards);
    document.getElementById("filterMonth")?.addEventListener("change", () => {
        state.reservationsPage = 1;
        renderReservationCards();
    });
    document.getElementById("filterYear")?.addEventListener("change", () => {
        state.reservationsPage = 1;
        renderReservationCards();
    });
}

function populateYearDropdown() {
    const yearSelect = document.getElementById("filterYear");
    if (!yearSelect) return;

    yearSelect.innerHTML = '<option value="All">Year: All</option>';

    const currentYear = new Date().getFullYear();
    for (let i = 0; i < 5; i++) {
        const year = currentYear + i;
        const opt = document.createElement("option");
        opt.value = year;
        opt.innerHTML = year;
        yearSelect.appendChild(opt);
    }
}

initReservationListeners();
renderReservationCards();

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        document.querySelector(".modal-overlay.active")?.classList.remove("active");
        document.body.style.overflow = "";
    }
});

let currentEditingCinemaId = null;

const editCinemaModal = document.getElementById("editCinemaModal");
const cinemaModalBackdrop = document.getElementById("cinemaModalBackdrop");
const cinemaModalCloseBtn = document.getElementById("cinemaModalCloseBtn");

const addCinemaModal = document.getElementById("addCinemaModal");
const addCinemaModalBackdrop = document.getElementById("addCinemaModalBackdrop");
const addCinemaModalCloseBtn = document.getElementById("addCinemaModalCloseBtn");
const cancelAddCinemaBtn = document.getElementById("cancelAddCinemaBtn");

function openEditCinemaModal() {
    editCinemaModal.classList.add("active");
    document.body.style.overflow = "hidden";
}

function closeEditCinemaModal() {
    editCinemaModal.classList.remove("active");
    document.body.style.overflow = "";
}

function openAddCinemaModal() {
    addCinemaModal.classList.add("active");
    document.body.style.overflow = "hidden";
}

function closeAddCinemaModal() {
    addCinemaModal.classList.remove("active");
    document.body.style.overflow = "";
    document.getElementById("cinemaFormAdd").reset();
    document.getElementById("cinemaFileNameAdd").textContent = "NO FILE SELECTED";
}

if (cinemaModalCloseBtn) {
    cinemaModalCloseBtn.addEventListener("click", closeEditCinemaModal);
}
if (cinemaModalBackdrop) {
    cinemaModalBackdrop.addEventListener("click", closeEditCinemaModal);
}

if (addCinemaModalCloseBtn) addCinemaModalCloseBtn.addEventListener("click", closeAddCinemaModal);
if (addCinemaModalBackdrop) addCinemaModalBackdrop.addEventListener("click", closeAddCinemaModal);
if (cancelAddCinemaBtn) cancelAddCinemaBtn.addEventListener("click", closeEditCinemaModal);

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        if (editCinemaModal.classList.contains("active")) {
            closeEditCinemaModal();
        }
        if (addCinemaModal.classList.contains("active")) {
            closeAddCinemaModal();
        }
    }
});

function renderCinemas() {
    const cinemasGrid = document.getElementById("cinemasGrid");

    const cinemasHTML = state.cinemas.map(cinema => `
    <div class="cinema-card">
      <div class="cinema-poster"><img src="${cinema.image}" alt="${cinema.name}" onerror="this.src='img/dandadann.jpg'" /></div>
      <h3 class="cinema-title">${cinema.name}</h3>
      <p class="cinema-branch">${cinema.branch}</p>
      <button class="edit-cinema-btn" data-cinema-id="${cinema.id}">EDIT CINEMA</button>
    </div>
  `).join("");

    const addCinemaHTML = `
    <div class="cinema-card add-cinema">
      <div class="cinema-poster add-poster"><span class="plus-icon">+</span></div>
      <h3 class="cinema-title">ADD CINEMA</h3>
    </div>
  `;

    cinemasGrid.innerHTML = cinemasHTML + addCinemaHTML;

    document.querySelectorAll(".edit-cinema-btn").forEach(btn => {
        btn.addEventListener("click", (e) => {
            const cinemaId = parseInt(e.target.dataset.cinemaId);
            currentEditingCinemaId = cinemaId;
            const cinema = state.cinemas.find(c => c.id === cinemaId);
            if (cinema) {
                document.querySelector("#cinemaForm input[name='name']").value = cinema.name;
                document.querySelector("#cinemaForm input[name='branch']").value = cinema.branch;
                document.querySelector("#cinemaForm input[name='price']").value = cinema.price;
                document.querySelector("#cinemaForm input[name='seats']").value = cinema.seats;
                document.querySelector("#cinemaForm input[name='rowA']").value = cinema.rowA;
                document.querySelector("#cinemaForm input[name='rowB']").value = cinema.rowB;
                document.querySelector("#cinemaForm input[name='rowC']").value = cinema.rowC;
                document.querySelector("#cinemaForm input[name='rowD']").value = cinema.rowD;
                document.querySelector("#cinemaForm input[name='rowE']").value = cinema.rowE;
                document.getElementById("cinemaFileName").textContent = "NO FILE SELECTED";
                openEditCinemaModal();
            }
        });
    });

    document.querySelector(".cinema-card.add-cinema").addEventListener("click", openAddCinemaModal);
}

handleFileButton("movieUploadBtn", "movieFileInput", "movieFileName");
handleFileButton("movieUploadBtnAdd", "movieFileInputAdd", "movieFileNameAdd");

function openEditMovieModal() {
    const movie = state.movies.find(m => m.id === currentEditingMovieId);
    const form = document.getElementById("movieForm"); // Get the form

    if (movie && form) {
        form.querySelector("input[name='title']").value = movie.title || "";
        form.querySelector("select[name='genre']").value = movie.genre || "Action";
        form.querySelector("textarea[name='description']").value = movie.description || "";
        form.querySelector("select[name='language']").value = movie.language || "English";
        form.querySelector("input[name='duration']").value = movie.duration || "";
        form.querySelector("input[name='releaseDate']").value = movie.releaseDate || "";
        form.querySelector("input[name='endDate']").value = movie.endDate || "";

        editMovieModal.classList.add("active");
        document.body.style.overflow = "hidden";
    } else {
        console.warn("Could not open modal: Form or Movie data is missing.");
    }
}

function closeEditMovieModal() {
    editMovieModal.classList.remove("active");
    document.body.style.overflow = "";
}

document.getElementById("movieForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);

    try {
        const response = await fetch('pages/update_movie.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();

        if (result.status === "success") {
            showToast("Database Updated! Reflection Successful.");
            loadPage('manage-movies');
            closeEditMovieModal();
        } else {
            alert("Error: " + result.message);
        }
    } catch (err) {
        console.error("Database connection failed", err);
    }
});

const deleteMovieBtn = document.getElementById("deleteMovieBtn");
if (deleteMovieBtn) {
    deleteMovieBtn.addEventListener("click", async () => {
        if (!currentEditingMovieId) return;

        if (confirm("Are you sure you want to delete this movie? This will also remove it from the customer site.")) {

            const formData = new FormData();
            formData.append('movieId', currentEditingMovieId);

            try {
                const response = await fetch('pages/delete_movie.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.status === "success") {
                    showToast("Movie Deleted Successfully.");
                    loadPage('manage-movies');
                    closeEditMovieModal();
                    currentEditingMovieId = null;
                } else {
                    alert("Delete failed: " + result.message);
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Failed to connect to the database.");
            }
        }
    });
}

const addForm = document.getElementById("movieFormAdd");

if (addForm) {
    addForm.onsubmit = null;

    addForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        console.log("Submit button triggered!");

        const formData = new FormData(addForm);

        const fileInput = document.getElementById("movieFileInputAdd");
        if (fileInput && fileInput.files[0]) {
            formData.append("movieFile", fileInput.files[0]);
        }

        try {
            const response = await fetch('pages/add_movie_db.php', {
                method: 'POST',
                body: formData
            });

            const text = await response.text();
            console.log("Server Raw Response:", text);

            const result = JSON.parse(text);

            if (result.status === "success") {
                showToast("Movie Added Successfully!");
                loadPage('manage-movies');
                closeAddMovieModal();
            } else {
                alert("Error: " + result.message);
            }
        } catch (err) {
            console.error("Fetch Error:", err);
            alert("Failed to connect to the server.");
        }
    });
}

function openAddMovieModal() {
    addMovieModal.classList.add("active");
    document.body.style.overflow = "hidden";

    const container = document.getElementById('scheduleContainerAdd');
    if (container) {
        container.innerHTML = '';
    }
}

function closeAddMovieModal() {
    addMovieModal.classList.remove("active");
    document.body.style.overflow = "";
    document.getElementById("movieFormAdd").reset();
    document.getElementById("movieFileNameAdd").textContent = "NO FILE SELECTED";
}

if (cancelAddMovieBtn) cancelAddMovieBtn.addEventListener("click", closeAddMovieModal);


// --- Profile Modal Functions ---
function openProfileEditor(mode) {
    const modal = document.getElementById("profileEditModal");
    const title = document.getElementById("profileModalTitle");
    if (!modal) return;

    modal.classList.remove("mode-personal", "mode-address");
    modal.classList.add(`mode-${mode}`);

    if (mode === 'personal') {
        title.innerText = "EDIT PROFILE";
        document.getElementById("edit_fullName").value = document.getElementById("prof-name").innerText;
        document.getElementById("edit_email").value = document.getElementById("prof-email").innerText;
        document.getElementById("edit_phone").value = document.getElementById("prof-phone").innerText;
        document.getElementById("edit_dob").value = document.getElementById("prof-dob").innerText;
        document.getElementById("edit_gender").value = document.getElementById("prof-gender").innerText;
    }
    else if (mode === 'address') {
        title.innerText = "EDIT ADDRESS";
        document.getElementById("edit_country").value = document.getElementById("prof-country").innerText;
        document.getElementById("edit_city").value = document.getElementById("prof-city").innerText;
        document.getElementById("edit_postal").value = document.getElementById("prof-postal").innerText;
    }

    modal.classList.add("active");
    document.body.style.overflow = "hidden";
}

function closeProfileModal() {
    document.getElementById("profileEditModal").classList.remove("active");
    document.body.style.overflow = "";
}

document.addEventListener('click', function (e) {
    const isCloseBtn = e.target.closest('.modal-close');
    const isBackdrop = e.target.classList.contains('modal-backdrop');

    if (isCloseBtn || isBackdrop) {
        const activeOverlay = document.querySelector('.modal-overlay.active');

        if (activeOverlay) {
            const modalId = activeOverlay.id;

            if (modalId === 'profileEditModal') closeProfileModal();
            else if (modalId === 'editMovieModal') closeEditMovieModal();
            else if (modalId === 'addMovieModal') closeAddMovieModal();
            else if (modalId === 'ticketModal') closeTicketModal();
        }
    }
});

document.getElementById("modalCloseBtn")?.addEventListener("click", closeEditMovieModal);
document.getElementById("modalBackdrop")?.addEventListener("click", closeEditMovieModal);

document.getElementById("addMovieModalCloseBtn")?.addEventListener("click", closeAddMovieModal);
document.getElementById("addMovieModalBackdrop")?.addEventListener("click", closeAddMovieModal);

document.getElementById("profileModalCloseBtn")?.addEventListener("click", closeProfileModal);
document.getElementById("profileModalBackdrop")?.addEventListener("click", closeProfileModal);

const profForm = document.getElementById("accountForm");
if (profForm) {
    profForm.addEventListener("submit", function (e) {
        e.preventDefault();
        const modal = document.getElementById("profileEditModal");

        if (!state.profile) state.profile = { ...DEFAULT_STATE.profile };

        if (modal.classList.contains("mode-personal")) {
            const nameVal = document.getElementById("edit_fullName").value.trim().toUpperCase();

            document.getElementById("prof-name").innerText = nameVal;
            document.getElementById("display-name-header").innerText = nameVal;
            document.getElementById("prof-email").innerText = document.getElementById("edit_email").value.toUpperCase();
            document.getElementById("prof-phone").innerText = document.getElementById("edit_phone").value;
            document.getElementById("prof-dob").innerText = document.getElementById("edit_dob").value.toUpperCase();
            document.getElementById("prof-gender").innerText = document.getElementById("edit_gender").value.toUpperCase();

            state.profile.fullName = nameVal;
            state.profile.email = document.getElementById("edit_email").value.toUpperCase();
            state.profile.phone = document.getElementById("edit_phone").value;
            state.profile.dob = document.getElementById("edit_dob").value.toUpperCase();
            state.profile.gender = document.getElementById("edit_gender").value.toUpperCase();
        }
        else if (modal.classList.contains("mode-address")) {
            const cityVal = document.getElementById("edit_city").value.trim().toUpperCase();
            const countryVal = document.getElementById("edit_country").value.trim().toUpperCase();
            const postalVal = document.getElementById("edit_postal").value;

            document.getElementById("prof-city").innerText = cityVal;
            document.getElementById("prof-country").innerText = countryVal;
            document.getElementById("prof-postal").innerText = postalVal;

            const badge = document.getElementById("prof-location-badge");
            if (badge) badge.innerText = `${cityVal}, ${countryVal}`;

            state.profile.city = cityVal;
            state.profile.country = countryVal;
            state.profile.postal = postalVal;
        }

        saveState();
        showToast("Changes Saved Successfully!");
        closeProfileModal();
    });
}

function initAvatarUpload() {
    const input = document.getElementById("accountFileInput");

    if (!input) return;

    input.addEventListener("change", function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (event) {
            const base64Image = event.target.result;
            const targetImg = document.querySelector(".avatar-wrapper img");
            if (targetImg) targetImg.src = base64Image;

            state.profile.avatar = base64Image;
            saveState();
            if (typeof showToast === "function") showToast("Profile picture saved!");
        };
        reader.readAsDataURL(file);
    });
}

function initProfileUI() {
    const p = state.profile;
    if (!p) return;

    if (document.getElementById("prof-name")) document.getElementById("prof-name").innerText = p.fullName;
    if (document.getElementById("prof-email")) document.getElementById("prof-email").innerText = p.email;
    if (document.getElementById("prof-phone")) document.getElementById("prof-phone").innerText = p.phone;
    if (document.getElementById("prof-dob")) document.getElementById("prof-dob").innerText = p.dob;
    if (document.getElementById("prof-gender")) document.getElementById("prof-gender").innerText = p.gender;

    if (document.getElementById("prof-city")) document.getElementById("prof-city").innerText = p.city;
    if (document.getElementById("prof-country")) document.getElementById("prof-country").innerText = p.country;
    if (document.getElementById("prof-postal")) document.getElementById("prof-postal").innerText = p.postal;

    if (document.getElementById("display-name-header")) document.getElementById("display-name-header").innerText = p.fullName;

    const badge = document.getElementById("prof-location-badge");
    if (badge) badge.innerText = `${p.city}, ${p.country}`;

    const targetImg = document.querySelector(".avatar-wrapper img");
    if (targetImg && p.avatar) {
        targetImg.src = p.avatar;
    }
}

initProfileUI();

function showToast(message) {
    const toast = document.getElementById("toast");
    if (!toast) return;

    toast.innerText = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}

function addScheduleDateGroup(mode = 'add', dateValue = '', timesArray = []) {
    const containerId = mode === 'edit' ? 'scheduleContainerEdit' : 'scheduleContainerAdd';
    const container = document.getElementById(containerId);
    if (!container) return;

    const groupId = 'group_' + Date.now() + Math.random().toString(36).substr(2, 5);
    const group = document.createElement('div');
    group.className = 'schedule-date-group';
    group.style.border = '1px solid #a53a29';
    group.style.padding = '15px';
    group.style.borderRadius = '8px';
    group.style.marginBottom = '15px';

    group.innerHTML = `
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
        <label class="text-tix-red" style="font-size:12px; font-weight:bold;">DATE</label>
        <span class="text-tix-red" style="cursor:pointer; font-size:11px; font-weight:bold;" onclick="this.parentElement.parentElement.remove()">REMOVE DATE</span>
    </div>
    <input type="date" name="sch_dates[]" class="input" value="${dateValue}" required style="margin-bottom:15px; border-color: #a53a29;">
    
    <label class="text-tix-red" style="font-size:12px; display:block; margin-bottom:8px; font-weight:bold;">TIMES</label>
    <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
        <div id="bubbles_${groupId}" style="display:flex; flex-wrap:wrap; gap:8px;"></div>
        
        <div style="position:relative;">
            <select class="time-selector" 
                onchange="createTimeBubble(this, '${groupId}'); this.size=1; this.blur();" 
                onmousedown="if(this.options.length > 5){this.size=5;}" 
                onblur="this.size=1;"
                style="border-color: #a53a29; position: absolute; z-index: 100; background: #1a1a1a; color: white; width: 120px;">
                <option value="">+ TIME</option>
                <option value="01:00 AM">1:00 AM</option>
                <option value="02:00 AM">2:00 AM</option>
                <option value="03:00 AM">3:00 AM</option>
                <option value="04:00 AM">4:00 AM</option>
                <option value="05:00 AM">5:00 AM</option>
                <option value="06:00 AM">6:00 AM</option>
                <option value="07:00 AM">7:00 AM</option>
                <option value="08:00 AM">8:00 AM</option>
                <option value="09:00 AM">9:00 AM</option>
                <option value="10:00 AM">10:00 AM</option>
                <option value="11:00 AM">11:00 AM</option>
                <option value="12:00 PM">12:00 PM</option>
                <option value="01:00 PM">01:00 PM</option>
                <option value="02:00 PM">02:00 PM</option>
                <option value="03:00 PM">03:00 PM</option>
                <option value="04:00 PM">04:00 PM</option>
                <option value="05:00 PM">05:00 PM</option>
                <option value="06:00 PM">06:00 PM</option>
                <option value="07:00 PM">07:00 PM</option>
                <option value="08:00 PM">08:00 PM</option>
                <option value="09:00 PM">09:00 PM</option>
                <option value="10:00 PM">10:00 PM</option>
                <option value="11:00 PM">11:00 PM</option>
                <option value="12:00 AM">12:00 AM</option>
            </select>
            <div style="width: 120px; height: 35px;"></div>
        </div>
    </div>
`;
    container.appendChild(group);

    if (timesArray.length > 0) {
        const bubbleContainer = document.getElementById(`bubbles_${groupId}`);
        timesArray.forEach(time => {
            const bubble = document.createElement('div');
            bubble.className = 'time-bubble';
            bubble.innerHTML = `
    ${time}
    <input type="hidden" name="sch_times[${groupId}][]" value="${time}">
    <span onclick="this.parentElement.remove()" style="cursor:pointer; margin-left:5px; font-weight:bold; color:white;">&times;</span>
`;
            bubbleContainer.appendChild(bubble);
        });
    }
}

function createTimeBubble(selectEl, groupId) {
    const time = selectEl.value;
    if (!time) return;

    const bubbleContainer = document.getElementById(`bubbles_${groupId}`);

    const existingTimes = Array.from(bubbleContainer.querySelectorAll('input[type="hidden"]'))
        .map(input => input.value);

    if (existingTimes.includes(time)) {
        if (typeof showToast === "function") showToast("Time already added for this date!");
        selectEl.value = "";
        return;
    }

    const bubble = document.createElement('div');
    bubble.className = 'time-bubble text-tix-red';

    bubble.innerHTML = `
        ${time}
        <input type="hidden" name="sch_times[${groupId}][]" value="${time}">
        <span onclick="this.parentElement.remove()" style="cursor:pointer; margin-left:5px; font-weight:bold; color:white;">&times;</span>
    `;

    bubbleContainer.appendChild(bubble);

    selectEl.value = "";
}

// Dashboard Function
async function refreshDashboardStats() {
    try {
        const response = await fetch('pages/get_dashboard_stats.php');
        const data = await response.json();

        // 1. Basic Totals
        document.getElementById('stat-total-users').innerText = data.total_users;

        const totalBookingsH3 = document.getElementById('stat-total-bookings');
        if (totalBookingsH3) {
            totalBookingsH3.innerText = data.total_bookings;
        }

        // 2. Checkout Time Gauge Logic
        const checkoutH3 = document.getElementById('stat-checkout-time');
        const gaugeCircle = document.getElementById('checkout-gauge-progress');
        const gaugePercent = document.getElementById('gauge-percent');

        if (checkoutH3 && gaugeCircle) {
            const time = data.checkout_time;
            checkoutH3.innerText = time + "s";

            const target = 60;
            const score = Math.max(0, target - time);
            const percentage = (score / target) * 100;

            const circumference = 251.2;
            const offset = circumference - (percentage / 100) * circumference;

            gaugeCircle.style.strokeDashoffset = offset;
            if (gaugePercent) gaugePercent.innerText = Math.round(percentage) + "%";

            // Change color based on speed
            if (time > 45) {
                gaugeCircle.style.stroke = "#ef6666"; // Red (Slow)
                checkoutH3.style.color = "#ef6666";
            } else if (time > 25) {
                gaugeCircle.style.stroke = "#efbc57"; // Yellow (Average)
                checkoutH3.style.color = "#efbc57";
            } else {
                gaugeCircle.style.stroke = "#50ce8b"; // Green (Fast)
                checkoutH3.style.color = "#81dd8f";
            }
        }

        // 3. Completed Subtitle
        const completedSpan = document.getElementById('stat-completed-count');
        if (completedSpan) {
            completedSpan.innerText = data.total_bookings + " COMPLETED";
        }

        // 4. Draw the Line Chart
        const chartLine = document.getElementById('chart-line');
        const chartArea = document.getElementById('chart-area');

        if (chartLine && data.checkout_bars && data.checkout_bars.length > 1) {
            const maxVal = Math.max(...data.checkout_bars, 10);
            const width = 100;
            const height = 40;
            const step = width / (data.checkout_bars.length - 1);

            const pointsArr = data.checkout_bars.map((val, i) => {
                const x = i * step;
                const y = height - ((val / maxVal) * (height - 5));
                return `${x},${y}`;
            });

            const pointsStr = pointsArr.join(' ');
            chartLine.setAttribute('points', pointsStr);
            const areaPath = `M 0,${height} L ${pointsStr} L 100,${height} Z`;
            chartArea.setAttribute('d', areaPath);
        }

        // 5. Popular Movies
        const ids = ['a', 'b', 'c', 'd', 'e'];
        const totalPop = data.popular_movies.reduce((s, m) => s + parseInt(m.count), 0);

        data.popular_movies.forEach((m, i) => {
            const bubble = document.getElementById(`bubble-${ids[i]}`);
            if (bubble) {
                bubble.innerText = Math.round((m.count / totalPop) * 100) + "%";
            }

            const legend = document.getElementById(`legend-${ids[i]}`);
            if (legend) {
                const icon = legend.querySelector('i').outerHTML;
                legend.innerHTML = `${icon} ${m.title}`;
            }
        });

        // 6. Top Grossing Bars
        const grossContainer = document.getElementById('grossing-bars-container');
        if (grossContainer && data.grossing_movies && data.grossing_movies.length > 0) {
            const maxVal = Math.max(...data.grossing_movies.map(m => parseFloat(m.total)), 1);
            const colors = ['#50ce8b', '#efbc57', '#f16c60', '#6f92ff', '#b880ff'];

            grossContainer.innerHTML = data.grossing_movies.map((m, i) => {
                const percentage = (m.total / maxVal) * 100;
                return `
            <div class="movie-row" style="display: flex; align-items: center; margin-bottom: 15px; gap: 15px;">
                <div class="movie-label" style="width: 120px; text-align: right; font-size: 11px; color: #ccc; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${m.title}">
                    ${m.title}
                </div>
                <div class="bar-track-horizontal" style="flex: 1; height: 25px; background: rgba(255,255,255,0.05); border-radius: 4px; overflow: hidden; position: relative;">
                    <div class="bar-horizontal" style="width: ${percentage}%; height: 100%; background: ${colors[i]}; transition: width 1s ease; border-radius: 0 4px 4px 0;"></div>
                    <span style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 10px; font-weight: bold; color: #fff;">
                        ₱${Number(m.total).toLocaleString()}
                    </span>
                </div>
            </div>
        `;
            }).join('');
        }

        // 8. Sales & Views 
        if (data.sales_views && data.sales_views.length > 0) {
            const salesBars = document.querySelectorAll('.bar.sales');
            const viewsBars = document.querySelectorAll('.bar.views');
            const monthLabels = document.querySelectorAll('.month small');

            const maxSales = Math.max(...data.sales_views.map(d => d.sales), 1000);
            const maxViews = Math.max(...data.sales_views.map(d => d.views), 10);

            data.sales_views.forEach((d, i) => {
                const monthName = d.month.toUpperCase();

                if (salesBars[i]) {
                    salesBars[i].style.height = (d.sales / maxSales * 100) + "%";
                    salesBars[i].setAttribute('title', `${monthName} Sales: ₱${Number(d.sales).toLocaleString()}`);
                    salesBars[i].style.pointerEvents = "auto";
                }

                if (viewsBars[i]) {
                    viewsBars[i].style.height = (d.views / maxViews * 100) + "%";
                    viewsBars[i].setAttribute('title', `${monthName} Views: ${Number(d.views).toLocaleString()}`);
                    viewsBars[i].style.pointerEvents = "auto";
                }

                if (monthLabels[i]) {
                    monthLabels[i].innerText = monthName;
                }
            });
            console.log("Tooltips updated successfully!");
        }

        // 9. Update Revenue Numbers (Monthly/Yearly)
        const mRev = document.getElementById('rev-monthly');
        const yRev = document.getElementById('rev-yearly');
        if (mRev) mRev.innerText = "₱" + Number(data.monthly_total).toLocaleString();
        if (yRev) yRev.innerText = "₱" + Number(data.yearly_total).toLocaleString();

        // 10. Draw Total Bookings Sparkline + Interactive Nodes
        const bookingLine = document.getElementById('booking-line');
        const bookingArea = document.getElementById('booking-area');
        const bookingZones = document.getElementById('booking-hover-zones');
        const bookingPoints = document.getElementById('booking-points-container');

        if (bookingLine && data.booking_trend && data.booking_trend.length > 1) {
            const maxVal = Math.max(...data.booking_trend, 5);
            const width = 100;
            const height = 40;
            const step = width / (data.booking_trend.length - 1);
            const dates = data.booking_dates || [];

            const coords = data.booking_trend.map((val, i) => ({
                x: i * step,
                y: height - ((val / maxVal) * (height - 10)) - 5
            }));

            const pointsStr = coords.map(c => `${c.x},${c.y}`).join(' ');
            bookingLine.setAttribute('points', pointsStr);
            bookingArea.setAttribute('d', `M 0,${height} L ${pointsStr} L 100,${height} Z`);

            if (bookingPoints) {
                bookingPoints.innerHTML = coords.map((c, i) => `
            <div class="user-data-point" 
                 style="left: ${c.x}%; top: ${(c.y / height) * 100}%;"
                 title="${dates[i] || 'Day'}: ${data.booking_trend[i]} Bookings">
            </div>
        `).join('');
            }

            if (bookingZones) {
                bookingZones.innerHTML = data.booking_trend.map((val, i) => `
            <div style="flex: 1; height: 100%; pointer-events: auto;" 
                 title="${dates[i] || 'Day'}: ${val} Bookings">
            </div>
        `).join('');
            }
        }

        // 11. Draw Total Users Sparkline
        const userLine = document.getElementById('user-line');
        const userArea = document.getElementById('user-area');
        const pointsContainer = document.getElementById('user-points-container');

        if (userLine && data.user_trend && data.user_trend.length > 1) {
            const maxVal = Math.max(...data.user_trend, 5);
            const width = 100;
            const height = 40;
            const step = width / (data.user_trend.length - 1);
            const months = data.user_months || [];

            const coords = data.user_trend.map((val, i) => ({
                x: i * step,
                y: height - ((val / maxVal) * (height - 10)) - 5
            }));

            const pointsStr = coords.map(c => `${c.x},${c.y}`).join(' ');
            userLine.setAttribute('points', pointsStr);
            userArea.setAttribute('d', `M 0,${height} L ${pointsStr} L 100,${height} Z`);

            pointsContainer.innerHTML = coords.map((c, i) => `
        <div class="user-data-point" 
             style="left: ${c.x}%; top: ${(c.y / height) * 100}%;"
             data-title="${months[i]}: ${data.user_trend[i]} Users"
             title="${months[i]}: ${data.user_trend[i]} Users">
        </div>
    `).join('');
        }
    } catch (err) {
        console.error("Sync Error:", err);
    }
}
