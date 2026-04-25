  <h1 class="form-title">MY PROFILE</h1>

  <div class="account-card profile-main-header">
    <div class="profile-header-content">
      <div class="avatar-wrapper">
        <img src="img/peri.jpg" alt="Profile" onerror="this.src='SVG(icons)/circle-user.svg'"/>
        <label for="accountFileInput" class="camera-overlay">📷</label>
        <input id="accountFileInput" type="file" accept="image/*" hidden />
      </div>
      <div class="header-info">
        <h2 class="display-name" id="display-name-header">PERI VALERO</h2>
        <div class="badge-row">
          <span class="role-badge">ADMIN</span>
          <span class="location-text" id="prof-location-badge">QUEZON CITY, PHILIPPINES</span>
        </div>
      </div>
    </div>
  </div>

<div class="account-card info-section-card">
  <div class="card-header-flex">
    <h4>PERSONAL INFORMATION</h4>
    <button class="edit-btn-pill" onclick="openProfileEditor('personal')">EDIT PROFILE</button>
  </div>
  <div class="info-details-grid">
    <div class="info-group"><label>FULL NAME</label><div class="value" id="prof-name">PERI VALERO</div></div>
    <div class="info-group"><label>EMAIL ADDRESS</label><div class="value" id="prof-email">PERIWOOFWOOF@GMAIL.COM</div></div>
    <div class="info-group"><label>PHONE NUMBER</label><div class="value" id="prof-phone">+63 915 487 6344</div></div>
    <div class="info-group"><label>DATE OF BIRTH</label><div class="value" id="prof-dob">NOVEMBER 14, 2045</div></div>
    <div class="info-group"><label>GENDER</label><div class="value" id="prof-gender">MALE</div></div>
  </div>
</div>

<div class="account-card info-section-card">
  <div class="card-header-flex">
    <h4>ADDRESS</h4>
    <button class="edit-btn-pill secondary" onclick="openProfileEditor('address')">EDIT ADDRESS</button>
  </div>
  <div class="info-details-grid">
    <div class="info-group">
      <label>COUNTRY</label>
      <div class="value" id="prof-country">PHILIPPINES</div>
    </div>
    <div class="info-group">
      <label>CITY/STATE</label>
      <div class="value" id="prof-city">QUEZON CITY, METRO MANILA</div>
    </div>
    <div class="info-group">
      <label>POSTAL CODE</label>
      <div class="value" id="prof-postal">1100</div>
    </div>
  </div>