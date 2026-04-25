<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<h1 class="page-title">DASHBOARD</h1>
<div class="page-subtitle">WELCOME, PERI!</div>

<div class="dashboard-main-container">
  
  <div class="dash-row top-row">
    <div class="panel bubble-panel">
        <div class="panel-head">
          <h4>Popular Movies</h4>
        </div>
        
        <div class="bubble-content-area">
          <div class="bubble-visual-packed">
            <div id="bubble-a" class="bubble a">0%</div>
            <div id="bubble-b" class="bubble b">0%</div>
            <div id="bubble-c" class="bubble c">0%</div>
            <div id="bubble-d" class="bubble d">0%</div>
            <div id="bubble-e" class="bubble e">0%</div>
          </div>
        </div>

        <div class="bubble-legend-packed">
          <span id="legend-a"><i style="background:#49c67f"></i> Loading...</span>
          <span id="legend-b"><i style="background:#efb445"></i> Loading...</span>
          <span id="legend-c"><i style="background:#ef6666"></i> Loading...</span>
          <span id="legend-d"><i style="background:#5c84ff"></i> Loading...</span>
          <span id="legend-e"><i style="background:#b16eff"></i> Loading...</span>
        </div>
      </div>

    <div class="stat-card mini">
    <div class="dot red-glow">
        <i class="ri-timer-line" style="font-size: 30px; color: #fff;"></i>
    </div>
    <div class="stat-main">
        <h3 id="stat-checkout-time">30s</h3>
        <p>CHECKOUT TIME</p>
        <div class="mini-meta">
            <span id="stat-completed-count" class="percentage">0 COMPLETED</span>
        </div>
    </div>
    <div class="stat-bottom" style="height: 80px; display: flex; justify-content: center; align-items: center; position: relative; margin-top: 10px;">
    <svg width="80" height="80" viewBox="0 0 100 100" style="transform: rotate(-90deg);">
        <circle cx="50" cy="50" r="40" stroke="rgba(255,255,255,0.05)" stroke-width="8" fill="transparent" />
        <circle id="checkout-gauge-progress" cx="50" cy="50" r="40" 
                stroke="#50ce8b" stroke-width="8" fill="transparent" 
                stroke-dasharray="251.2" stroke-dashoffset="251.2" 
                stroke-linecap="round" style="transition: stroke-dashoffset 1s ease, stroke 0.5s ease;" />
    </svg>
    <small id="gauge-percent" style="position: absolute; font-size: 10px; color: #888; font-weight: 800; top: 50%; left: 50%; transform: translate(-50%, -50%);"></small>
</div>
</div>
      </div>
  </div>

  <div class="dash-row"> 
  <div class="panel chart-panel-main">
    <div class="panel-head" style="display: flex; justify-content: space-between; align-items: center;">
      <h4>SALES & VIEWS</h4>
      <div class="chart-legend" style="display: flex; gap: 10px; font-size: 11px;">
        <span style="display: flex; align-items: center; gap: 5px; color: #888;">
          <i style="width:8px; height:8px; background:#efbc57; border-radius:2px; display:inline-block;"></i> Sales
        </span>
        <span style="display: flex; align-items: center; gap: 5px; color: #888;">
          <i style="width:8px; height:8px; background:#74b9ff; border-radius:2px; display:inline-block;"></i> Views
        </span>
      </div>
    </div>

    <div class="chart-wrap">
      <div class="y-axis"><span>80</span><span>60</span><span>40</span><span>20</span><span>0</span></div>
      <div class="bar-area">
        <div class="month"><div class="month-bars"><span class="bar sales" style="height:48%"></span><span class="bar views" style="height:45%"></span></div><small>Jan</small></div>
        <div class="month"><div class="month-bars"><span class="bar sales" style="height:35%"></span><span class="bar views" style="height:60%"></span></div><small>Feb</small></div>
        <div class="month"><div class="month-bars"><span class="bar sales" style="height:55%"></span><span class="bar views" style="height:75%"></span></div><small>Mar</small></div>
        <div class="month"><div class="month-bars"><span class="bar sales" style="height:40%"></span><span class="bar views" style="height:85%"></span></div><small>Apr</small></div>
        <div class="month"><div class="month-bars"><span class="bar sales" style="height:65%"></span><span class="bar views" style="height:60%"></span></div><small>May</small></div>
        <div class="month"><div class="month-bars"><span class="bar sales" style="height:50%"></span><span class="bar views" style="height:55%"></span></div><small>Jun</small></div>
      </div>
    </div>

    <div class="summary-grid">
  <div class="summary-box">
    <div class="ring blue"></div>
    <div>
      <strong>Monthly</strong>
      <h5 id="rev-monthly">65,127</h5> <small>LIVE REVENUE</small>
    </div>
  </div>
  <div class="summary-box">
    <div class="ring yellow"></div>
    <div>
      <strong>Yearly</strong>
      <h5 id="rev-yearly">984,246</h5> <small>TOTAL GROSS</small>
    </div>
  </div>
</div>
  </div>

  <div class="stat-card mini" id="stat-total-bookings-card" style="position: relative; overflow: hidden;">
    <div class="dot red-glow">
        <i class="ri-calendar-check-line" style="font-size: 30px; color: #fff;"></i>
    </div>
    <div class="stat-main" style="position: relative; z-index: 2;">
        <h3 id="stat-total-bookings">0</h3>
        <p>TOTAL BOOKINGS</p>
        <div class="mini-meta">
            <span class="percentage" style="color:#50ce8b">LIVE</span>
        </div>
    </div>
    <div class="stat-bottom" style="height: 60px; position: absolute; bottom: 0; left: 0; width: 100%; z-index: 5;">
    <div id="booking-points-container" style="position: absolute; inset: 0; z-index: 20; pointer-events: none;"></div>
    
    <div id="booking-hover-zones" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; z-index: 10;"></div>
    
    <svg id="bookings-sparkline" viewBox="0 0 100 40" preserveAspectRatio="none" style="width:100%; height:100%; z-index: 1;">
        <defs>
            <linearGradient id="booking-grad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="rgba(80, 206, 139, 0.4)" />
                <stop offset="100%" stop-color="rgba(80, 206, 139, 0)" />
            </linearGradient>
        </defs>
        <path id="booking-area" d="" fill="url(#booking-grad)"></path>
        <polyline id="booking-line" fill="none" stroke="#50ce8b" stroke-width="2" points=""></polyline>
    </svg>
</div>
</div>
</div>

  <div class="dash-row bottom-row">
    <div class="panel grossing-panel">
  <div class="panel-head">
    <h4>Top Grossing Movies</h4>
  </div>

  <div class="grossing-horizontal-wrapper">
    <div id="grossing-bars-container" class="horizontal-bars-content">
       <div class="movie-row-skeleton">Loading...</div>
    </div>
    
    <div class="x-axis-labels" style="display: flex; justify-content: space-between; margin-left: 120px; padding-top: 10px; border-top: 1px solid #333; color: #666; font-size: 10px;">
        <span>0</span><span>25%</span><span>50%</span><span>75%</span><span>100%</span>
    </div>
  </div>
</div>

    <div class="stat-card mini" id="stat-total-users-card" style="position: relative; overflow: hidden;">
    <div class="dot red-glow">
        <i class="ri-group-line" style="font-size: 30px; color: #fff;"></i>
    </div>
    <div class="stat-main" style="position: relative; z-index: 2;">
        <h3 id="stat-total-users">0</h3>
        <p>TOTAL REGISTERED USERS</p>
        <div class="mini-meta">
            <span class="percentage" style="color:#50ce8b">LIVE</span>
        </div>
    </div>

    <div class="stat-bottom" style="height: 60px; position: absolute; bottom: 0; left: 0; width: 100%; z-index: 1;">
    <div id="user-points-container" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10;"></div>
    
    <svg id="users-sparkline" viewBox="0 0 100 40" preserveAspectRatio="none" style="width:100%; height: 100%;">
        <defs>
            <linearGradient id="user-grad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="rgba(80, 206, 139, 0.4)" />
                <stop offset="100%" stop-color="rgba(80, 206, 139, 0)" />
            </linearGradient>
        </defs>
        <path id="user-area" d="" fill="url(#user-grad)"></path>
        <polyline id="user-line" fill="none" stroke="#50ce8b" stroke-width="2" points=""></polyline>
    </svg>
</div>
</div>
  </div>
</div>