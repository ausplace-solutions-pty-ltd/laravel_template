@extends('layout_booking')

@section("title", "Home")

@section("content")

@php
@endphp

<style>
:root{
  --bg:#f4f6fb;
  --card:#ffffff;
  --text:#111827;
  --muted:#6b7280;
  --line:#e5e7eb;
  --primary:#2563eb;
  --primaryHover:#1e4ed8;
  --soft:#eff6ff;
}

*{ box-sizing:border-box; }

body{
  margin:0;
  font-family:-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
  background:var(--bg);
  color:var(--text);
}

/* ================= NAVBAR ================= */
.navbar{
  position:sticky;
  top:0;
  z-index:50;
  background:rgba(255,255,255,.9);
  backdrop-filter: blur(10px);
  border-bottom:1px solid var(--line);
}

.nav-inner{
  max-width:1100px;
  margin:0 auto;
  padding:12px 16px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
}

.brand{
  display:flex;
  align-items:center;
  gap:10px;
  min-width:0;
}

.logo{
  width:34px;
  height:34px;
  border-radius:10px;
  background: radial-gradient(circle at 30% 30%, #93c5fd, #2563eb);
  flex:0 0 auto;
}

.brand-text{
  min-width:0;
}

.brand-name{
  font-weight:800;
  letter-spacing:.2px;
  line-height:1.1;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}

.brand-sub{
  font-size:12px;
  color:var(--muted);
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}

.nav-actions{
  display:flex;
  align-items:center;
  gap:10px;
}

.nav-link{
  display:none; /* hidden on mobile */
  font-size:14px;
  color:var(--muted);
  text-decoration:none;
  font-weight:600;
}

.nav-pill{
  padding:8px 12px;
  border:1px solid var(--line);
  border-radius:999px;
  text-decoration:none;
  color:var(--text);
  font-weight:700;
  font-size:13px;
  background:#fff;
}

.nav-cta{
  padding:9px 12px;
  border-radius:10px;
  background:var(--primary);
  color:#fff;
  text-decoration:none;
  font-weight:800;
  font-size:13px;
}

.nav-cta:hover{ background:var(--primaryHover); }

/* Show more links on wider screens */
@media (min-width: 860px){
  .nav-link{ display:inline-block; }
}

/* ================= PAGE ================= */
.wrap{
  max-width:1100px;
  margin: 18px auto 90px;
  padding: 0 16px;
}

.header{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:14px;
  margin: 14px 0 16px;
}

.header h1{
  margin:0 0 6px;
  font-size:22px;
  font-weight:900;
}

.header p{
  margin:0;
  color:var(--muted);
  font-size:13px;
  line-height:1.4;
}

.badge{
  flex:0 0 auto;
  font-size:12px;
  font-weight:800;
  color:#1d4ed8;
  background:var(--soft);
  border:1px solid #dbeafe;
  padding:6px 10px;
  border-radius:999px;
}

/* Main grid: two columns desktop, one column mobile */
.grid{
  display:grid;
  grid-template-columns: 1.2fr .8fr;
  gap:16px;
}

@media (max-width: 900px){
  .grid{ grid-template-columns: 1fr; }
}

.card{
  background:var(--card);
  border:1px solid var(--line);
  border-radius:16px;
  padding:16px;
}

.section-title{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  font-size:15px;
  font-weight:900;
  margin:0 0 12px;
}

.helper{
  color:var(--muted);
  font-weight:600;
  font-size:12px;
}

.stack{ display:grid; gap:10px; }

/* Services */
.service{
  display:flex;
  justify-content:space-between;
  gap:12px;
  padding:12px;
  border:1px solid var(--line);
  border-radius:14px;
  background:#fff;
}

.service:hover{
  border-color:#bfdbfe;
  background:var(--soft);
}

.service strong{
  display:block;
  font-size:14px;
  margin-bottom:3px;
}

.service small{
  display:block;
  color:var(--muted);
  font-size:12px;
}

.price{
  font-weight:900;
  font-size:14px;
  white-space:nowrap;
}

/* Controls row */
.controls{
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap:10px;
  margin-top:12px;
}

@media (max-width: 420px){
  .controls{ grid-template-columns: 1fr; }
}

label{
  display:block;
  font-size:12px;
  color:var(--muted);
  margin-bottom:6px;
  font-weight:700;
}

input, select, textarea{
  width:100%;
  padding:10px 12px;
  border:1px solid var(--line);
  border-radius:12px;
  font-size:14px;
  background:#fff;
}

textarea{ min-height:90px; resize:vertical; }

/* Slots: big, tappable, wrap cleanly on mobile */
.slots{
  display:grid;
  grid-template-columns: repeat(4, 1fr);
  gap:10px;
  margin-top:10px;
}

@media (max-width: 900px){
  .slots{ grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 520px){
  .slots{ grid-template-columns: repeat(2, 1fr); }
}

.slot{
  text-align:center;
  padding:12px 10px;
  border-radius:14px;
  border:1px solid var(--line);
  background:#fff;
  font-weight:800;
  font-size:13px;
  cursor:pointer;
}

.slot:hover{
  border-color:#bfdbfe;
  background:var(--soft);
}

/* Summary rows */
.summary{
  display:grid;
  gap:8px;
  font-size:14px;
  margin-top:8px;
}

.summary-row{
  display:flex;
  justify-content:space-between;
  gap:10px;
  color:var(--muted);
}

.summary-row b{
  color:var(--text);
}

.total{
  padding-top:10px;
  border-top:1px dashed var(--line);
  font-weight:900;
  color:var(--text);
}

/* Desktop button */
.btn{
  width:100%;
  border:none;
  border-radius:14px;
  padding:12px 14px;
  background:var(--primary);
  color:#fff;
  font-weight:900;
  font-size:14px;
  cursor:pointer;
}

.btn:hover{ background:var(--primaryHover); }

.note{
  margin-top:10px;
  font-size:12px;
  color:var(--muted);
  line-height:1.45;
}

/* Sticky mobile CTA */
.mobile-cta{
  display:none;
}

@media (max-width: 900px){
  .mobile-cta{
    display:block;
    position:fixed;
    left:0;
    right:0;
    bottom:0;
    background:rgba(244,246,251,.9);
    backdrop-filter: blur(10px);
    border-top:1px solid var(--line);
    padding:10px 12px;
    z-index:60;
  }

  .mobile-cta .inner{
    max-width:1100px;
    margin:0 auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:0 4px;
  }

  .mobile-cta .mini{
    min-width:0;
  }

  .mobile-cta .mini div:first-child{
    font-weight:900;
    font-size:13px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
  }

  .mobile-cta .mini div:last-child{
    color:var(--muted);
    font-size:12px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
  }

  .mobile-cta .btn{
    width:auto;
    padding:12px 14px;
    white-space:nowrap;
  }

  /* Hide the desktop button (optional) */
  .desktop-confirm{ display:none; }
}
</style>

<body>
  <!-- NAV -->
  <!-- PAGE -->
  <main class="wrap">
    <div class="header">
      <div>
        <h1>Book an Appointment</h1>
        <p>Select a service, pick a date, and choose an available time slot to confirm.</p>
      </div>
      <div class="badge">Secure checkout</div>
    </div>

    <div class="grid">
      <!-- LEFT -->
      <section class="card">
        <div class="section-title">
          <span>Choose a service</span>
          <span class="helper">Step 1 of 3</span>
        </div>

        <div class="stack">
          <div class="service">
            <div>
              <strong>Standard Consultation (30 min)</strong>
              <small>General discussion and next steps</small>
            </div>
            <div class="price">$45</div>
          </div>

          <div class="service">
            <div>
              <strong>Extended Session (60 min)</strong>
              <small>In-depth appointment and review</small>
            </div>
            <div class="price">$80</div>
          </div>
        </div>

        <div class="controls">
          <div style="width:90%;">
            <label for="date">Date</label>
            <input id="date" type="date" value="2026-03-20">
          </div>
          <div>
            <label for="location">Location</label>
            <select id="location">
              <option selected>Main Clinic</option>
              <option>West Branch</option>
              <option>Online (Video)</option>
            </select>
          </div>
        </div>

        <div class="section-title" style="margin-top:14px;">
          <span>Available time slots</span>
          <span class="helper">Local time</span>
        </div>

        <div class="slots" aria-label="Time slots">
          <div class="slot">09:00</div>
          <div class="slot">09:30</div>
          <div class="slot">10:00</div>
          <div class="slot">10:30</div>
          <div class="slot">11:30</div>
          <div class="slot">13:00</div>
          <div class="slot">14:30</div>
          <div class="slot">15:30</div>
        </div>
      </section>

      <!-- RIGHT -->
      <aside class="card">
        <div class="section-title">
          <span>Your details</span>
          <span class="helper">Step 2 of 3</span>
        </div>

        <div class="stack">
          <div>
            <label for="name">Full name</label>
            <input id="name" type="text" value="Alex Morgan">
          </div>

          <div>
            <label for="email">Email address</label>
            <input id="email" type="email" value="alex@example.com">
          </div>

          <div>
            <label for="phone">Phone</label>
            <input id="phone" type="tel" value="+1 555 123 4567">
          </div>

          <div>
            <label for="notes">Notes (optional)</label>
            <textarea id="notes" placeholder="Any optional information for your booking..."></textarea>
          </div>
        </div>

        <div class="section-title" style="margin-top:14px;">
          <span>Booking summary</span>
          <span class="helper">Step 3 of 3</span>
        </div>

        <div class="summary" aria-label="Booking summary">
          <div class="summary-row"><span>Service</span><b>Extended Session</b></div>
          <div class="summary-row"><span>Date</span><b>Mar 20, 2026</b></div>
          <div class="summary-row"><span>Time</span><b>10:00</b></div>
          <div class="summary-row"><span>Location</span><b>Main Clinic</b></div>
          <div class="summary-row total"><span>Total</span><b>$80</b></div>
        </div>

        <button class="btn desktop-confirm" style="margin-top:12px;">Confirm booking</button>
        <div class="note">Demo interface for visual use. No booking is actually submitted.</div>
      </aside>
    </div>
  </main>

  <!-- Sticky mobile CTA (looks great in phone screenshots) -->
  <div class="mobile-cta" role="region" aria-label="Confirm booking">
    <div class="inner">
      <div class="mini">
        <div>Extended Session • 10:00</div>
        <div>Mar 20, 2026 • Total $80</div>
      </div>
      <button class="btn">Confirm</button>
    </div>
  </div>
</body>


@endsection