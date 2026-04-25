<?php
require_once __DIR__ . '/../draft2/config.php';

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$admin_name = "PERI";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TIXCENTRAL Admin Dashboard</title>
    <link rel="stylesheet" href="TixcStyle.css" />
</head>
<body>
    <div class="mobile-backdrop" id="backdrop"></div>

    <div class="app">
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <img class="logo-full" src="img/logo.png" alt="TixCentral Logo" onerror="this.src='SVG(icons)/home.svg'" />
                <img class="logo-collapsed" src="img/simplelogo.png" alt="Logo" />
            </div>

            <nav class="nav-section">
                <div class="nav-item active" data-page="dashboard">
                    <img src="SVG(icons)/home.svg" alt="Dashboard" />
                    <span class="label">DASHBOARD</span>
                </div>

                <div class="nav-item" data-page="manage-movies">
                    <img src="SVG(icons)/film.svg" alt="Movies" />
                    <span class="label">MANAGE MOVIES</span>
                </div>

                <div class="nav-item" data-page="customers">
                    <img src="SVG(icons)/users.svg" alt="Customers" />
                    <span class="label">CUSTOMERS</span>
                </div>

                <div class="nav-item" data-page="reservations">
                    <img src="SVG(icons)/book-user.svg" alt="Reservations" />
                    <span class="label">RESERVATIONS</span>
                </div>

                <div class="nav-item" data-page="transactions">
                    <img src="SVG(icons)/list.png" alt="Transactions" />
                    <span class="label">TRANSACTIONS</span>
                </div>

                <div class="nav-item" data-page="account">
                    <img src="SVG(icons)/circle-user.svg" alt="Account" />
                    <span class="label">ACCOUNT</span>
                </div>
            </nav>
        </aside>

        <main class="main">
            <header class="topbar">
                <div class="top-left">
                    <button class="menu-btn" id="menuBtn" aria-label="Toggle Menu"><span></span></button>
                </div>
                <div class="top-user">
                    <span>HELLO, <?= htmlspecialchars($admin_name) ?></span>
                    <button class="logout-btn" id="logoutBtn">LOGOUT</button>
                </div>
            </header>

            <section class="content" id="main-content">
                <div class="loader-placeholder">Loading...</div>
            </section>
        </main>
    </div>

    <div class="toast" id="toast"></div>

    <div class="modal-overlay" id="editMovieModal">
        <div class="modal-backdrop" id="modalBackdrop"></div>
        <div class="modal-container">
            <button class="modal-close" id="modalCloseBtn">×</button>
            <h2 class="modal-title">EDIT MOVIE DETAILS</h2>
            <form id="movieForm" enctype="multipart/form-data">
                <div class="form-grid">
                    <input type="hidden" name="movieId" id="editMovieId">
                    <div class="field-full"><label>MOVIE NAME*</label><input class="input" name="title" required /></div>
                    <div class="field-full"><label>SYNOPSIS</label><textarea class="textarea" name="description" placeholder="Enter movie plot..."></textarea></div>
                    <div class="field"><label>GENRE</label><input class="input" name="genre" placeholder="e.g. Action, Sci-Fi" /></div>
                    <div class="field"><label>DURATION</label><input class="input" name="duration" placeholder="e.g. 1h 45m" /></div>
                    <div class="field"><label>SHOW DATE</label><input class="input" name="releaseDate" type="date" /></div>
                    
                    <div class="field-full">
                        <label>MOVIE SCHEDULES</label>
                        <div id="scheduleContainerEdit"></div>
                        <button type="button" class="file-btn btn-tix-red-outline" style="width: 100%; margin-top: 10px;" onclick="addScheduleDateGroup('edit')">
                            + ADD NEW SCHEDULE DATE
                        </button>
                    </div>

                    <div class="field-full">
                        <label>POSTER</label>
                        <div class="file-row">
                            <button type="button" class="file-btn" id="movieUploadBtn">UPLOAD</button>
                            <span class="file-name" id="movieFileName">NO FILE SELECTED</span>
                            <input type="file" id="movieFileInput" hidden accept="image/*" />
                        </div>
                    </div>
                </div>
                <div class="actions">
                    <button class="action-btn" type="submit">UPDATE MOVIE</button>
                    <button class="danger-btn" type="button" id="deleteMovieBtn">DELETE MOVIE</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="addMovieModal">
        <div class="modal-backdrop" id="addMovieModalBackdrop"></div>
        <div class="modal-container">
            <button class="modal-close" id="addMovieModalCloseBtn">×</button>
            <h2 class="modal-title">ADD NEW MOVIE</h2>
            <form id="movieFormAdd" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="field-full"><label>MOVIE NAME*</label><input class="input" name="title" required /></div>
                    <div class="field-full"><label>SYNOPSIS</label><textarea class="textarea" name="description"></textarea></div>
                    <div class="field"><label>GENRE</label><input class="input" name="genre" /></div>
                    <div class="field"><label>DURATION</label><input class="input" name="duration" /></div>
                    <div class="field"><label>SHOW DATE</label><input class="input" name="releaseDate" type="date" /></div>
                    
                    <div class="field-full" style="margin-top: 20px;">
                        <button type="button" id="addNewScheduleBtnAdd" class="file-btn btn-tix-red-outline" style="width: 100%;">
                            + ADD NEW SCHEDULE DATE
                        </button>
                        
                        <div id="scheduleContainerAdd" style="margin-top: 15px;"></div>
                    </div>

                    <div class="field-full">
                        <label>POSTER</label>
                        <div class="file-row">
                            <button type="button" class="file-btn" id="movieUploadBtnAdd">UPLOAD</button>
                            <span class="file-name" id="movieFileNameAdd">NO FILE SELECTED</span>
                            <input type="file" id="movieFileInputAdd" hidden accept="image/*" />
                        </div>
                    </div>
                </div>
                <div class="actions">
                    <button class="action-btn" type="submit">ADD MOVIE</button>
                    <button class="danger-btn" type="button" id="cancelAddMovieBtn">CANCEL</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="ticketModal">
        <div class="modal-backdrop" id="ticketModalBackdrop"></div>
        <div class="ticket-container">
            <button class="modal-close" id="ticketModalCloseBtn">×</button>
            
            <div class="ticket-main">
                <div class="ticket-qr">
                    <img id="ticketQRCode" src="" alt="QR Code" />
                </div>
                <div class="ticket-info">
                    <h2 class="ticket-movie-title" id="ticketMovie">MOVIE TITLE</h2>
                    <div class="ticket-id">TICKET ID: <span id="ticketID">XXXXXX</span></div>
                    
                    <div class="ticket-details-grid">
                        <div class="detail-item">
                            <label>NAME:</label>
                            <div id="ticketUser">USER NAME</div>
                        </div>
                        <div class="detail-item">
                            <label>MOVIE TIME:</label>
                            <div id="ticketTime">NOV. 15, 2026 1:00 PM</div>
                        </div>
                        <div class="detail-item">
                            <label>TOTAL:</label>
                            <div class="total-row">
                                <span id="ticketTotal">P560</span>
                                <span class="paid-tag">PAID</span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <label>SEATS:</label>
                            <div id="ticketSeats">A6, C7</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="scan-history-section">
                <div class="scan-title">
                    <img src="SVG(icons)/lock.svg" style="width: 22px; filter: invert(1); margin-right: 12px;" />
                    STAFF SCAN HISTORY
                </div>
                <div class="scan-history-border">
                    <div class="scan-grid">
                        <div class="scan-col">
                            <label class="red-label">STATUS:</label>
                            <div class="status-indicator">
                                <span class="dot-green"></span> VALIDATED/ SCANNED
                            </div>
                            <label class="red-label" style="margin-top: 18px;">VALIDATED BY:</label>
                            <div id="ticketStaffName">STAFF_ID 202 COUNTER 1</div>
                        </div>
                        <div class="scan-col">
                            <label class="red-label">SCAN TIME:</label>
                            <div id="ticketScanTime">NOV. 15, 2026 1:15 PM</div>
                            <label class="red-label" style="margin-top: 18px;">CINEMA ENTERED</label>
                            <div id="ticketCinemaName">CINEMA 1</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="profileEditModal">
        <div class="modal-backdrop" id="profileModalBackdrop"></div>
        <div class="modal-container">
            <button class="modal-close" id="profileModalCloseBtn">×</button>
            <h2 class="modal-title" id="profileModalTitle">EDIT PROFILE</h2>
            <form id="accountForm">
                <div class="form-grid">
                    <div class="field-full sec-personal"><label>FULL NAME</label><input class="input" id="edit_fullName" name="fullName" /></div>
                    <div class="field-full sec-personal"><label>EMAIL ADDRESS</label><input class="input" id="edit_email" name="email" type="email" /></div>
                    <div class="field sec-personal"><label>PHONE NUMBER</label><input class="input" id="edit_phone" name="phone" /></div>
                    <div class="field sec-personal"><label>DATE OF BIRTH</label><input class="input" id="edit_dob" name="dob" /></div>
                    <div class="field-full sec-personal">
                        <label>GENDER</label>
                        <select class="select" id="edit_gender" name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="field-full sec-address"><label>COUNTRY</label><input class="input" id="edit_country" name="country" /></div>
                    <div class="field-full sec-address"><label>CITY/STATE</label><input class="input" id="edit_city" name="city" /></div>
                    <div class="field-full sec-address"><label>POSTAL CODE</label><input class="input" id="edit_postal" name="postal" /></div>
                </div>
                <div class="actions">
                    <button class="action-btn" type="submit">SAVE CHANGES</button>
                    <button class="danger-btn" type="button" onclick="closeProfileModal()">CANCEL</button>
                </div>
            </form>
        </div>
    </div>

    <script src="TixcScript.js"></script>
</body>
</html>