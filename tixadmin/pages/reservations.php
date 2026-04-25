<h1 class="form-title">RESERVATION</h1>
<div class="reservation-controls">
    <input class="reservation-search" type="text" id="reservationSearch" placeholder="Search by Movie or User" />
    
    <select class="reservation-filter" id="reservationFilter">
        <option value="All">Status: All</option>
        <option value="CONFIRMED">Confirmed</option>
        <option value="USED">Used</option>
    </select>

    <select class="reservation-filter" id="filterMonth">
        <option value="All">Month: All</option>
        <option value="0">January</option>
        <option value="1">February</option>
        <option value="2">March</option>
        <option value="3">April</option>
        <option value="4">May</option>
        <option value="5">June</option>
        <option value="6">July</option>
        <option value="7">August</option>
        <option value="8">September</option>
        <option value="9">October</option>
        <option value="10">November</option>
        <option value="11">December</option>
    </select>

    <select class="reservation-filter" id="filterYear">
    <option value="All">Year: All</option>
    </select>
</div>

<div class="reservation-grid" id="reservationGrid"></div>
<div class="reservation-footer"></div>

<div id="ticketModal" class="modal-overlay">
    <div class="modal-backdrop" id="ticketModalBackdrop"></div>
    <div class="ticket-container">
        <div class="modal-close" id="ticketModalCloseBtn">&times;</div>
        
        <div class="ticket-main">
            <div class="ticket-qr">
                <img id="ticketQRCode" src="" alt="QR">
            </div>
            <div class="ticket-info">
                <h2 id="ticketMovie" class="ticket-movie-title">MOVIE TITLE</h2>
                <div id="ticketID" class="ticket-id">---</div>
                
                <div class="ticket-details-grid">
                    <div class="detail-item">
                        <label>USER</label>
                        <div id="ticketUser">---</div>
                    </div>
                    <div class="detail-item">
                        <label>CINEMA</label>
                        <div id="ticketCinemaName">---</div>
                    </div>
                    <div class="detail-item">
                        <label>TIME</label>
                        <div id="ticketTime">---</div>
                    </div>
                    <div class="detail-item">
                        <label>SEATS</label>
                        <div id="ticketSeats">---</div>
                    </div>
                    <div class="detail-item">
                        <label>TOTAL</label>
                        <div class="total-row">
                            <span id="ticketTotal" class="text-tix-red">---</span>
                            <span class="paid-tag">PAID</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="scan-history-section">
            <div class="scan-history-border">
                <div class="scan-title">STAFF SCAN HISTORY</div>
                <div class="scan-grid">
                    <div class="scan-item">
                        <label class="red-label">STATUS:</label>
                        <div id="scanStatus" class="status-indicator">
                            <div class="dot-green"></div>
                            <span>NOT SCANNED YET</span>
                        </div>
                    </div>
                    <div class="scan-item">
                        <label class="red-label">SCAN TIME:</label>
                        <div id="scanTime">---</div>
                    </div>
                    <div class="scan-item">
                        <label class="red-label">VALIDATED BY:</label>
                        <div id="validatedBy">---</div>
                    </div>
                    <div class="scan-item">
                        <label class="red-label">CINEMA ENTERED:</label>
                        <div id="cinemaEntered">---</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>