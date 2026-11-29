@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">China-ready maritime cadet program</div>
                <h1>Cadet batches &amp; training</h1>
                <div class="muted">Fresh Deck / Engine cadets; experienced recruitment follows a separate policy.</div>
            </div>
            <div class="actions">
                <a href="{{route('admin.cadet.program.index')}}" class="btn"> Cadet List </a>
                <button class="btn" onclick="editBatch()">Edit batch / policy</button>
                <button class=" btn primary"
                    onclick="enrolCadet()">+ Enrol cadet</button>
            </div>
        </div>
        <div class="grid four">
            <div class="card"><small>Capacity</small>
                <h1>24</h1>
            </div>
            <div class="card"><small>Deck seats</small>
                <h1>1 / 14</h1>
            </div>
            <div class="card"><small>Engine seats</small>
                <h1>1 / 10</h1>
            </div>
            <div class="card"><small>Package BDT</small>
                <h1>350,000</h1>
            </div>
        </div>
        <div class="card">
            <h2>China-Ready • Demonstration Batch</h2>
            <p>Confirm Required · Confirm Required · 2026-11-25 — 2027-02-24 <span class="badge warn">Dates / institute:
                    Confirm Required</span></p>
            <div class="steps">
                <div class="step"><b>Month 1</b>Basic Chinese, maritime language &amp; culture</div>
                <div class="step"><b>Month 2</b>Training, attendance, readiness &amp; selection coordination</div>
                <div class="step"><b>Month 3</b>Shipowner interview, selection &amp; individual joining; no regular
                    classes</div>
            </div>
            <p class="notice warn" style="margin-top:15px">Joining depends on shipowner selection, vacancy, documents,
                medical and travel readiness. A course completion date does not automatically become a vessel joining date.
            </p>
            <p><b>Package:</b> Visa &amp; documentation, Bangladesh→China air ticket, training, 3 months accommodation &amp;
                food, joining coordination. Medical charges, insurance and exact inclusions: <b>Confirm Required.</b></p>
            <details>
                <summary>Refund / extension policy — Confirm Required</summary>
                <div>Draft policy: company inability to arrange sign-on within 90 days of China arrival → proposed full
                    refund and return-flight support. Voluntary withdrawal / candidate-related failure → proposed no refund.
                    Final written terms, exclusions, payment timing, extension agreement and applicable compliance: Confirm
                    Required.<p>No Service Charge badge does not apply to this package. Stipend, later salary, rejoin bonus
                        and placement commitments require a principal-approved written contract.</p>
                </div>
            </details>
        </div>
        <div class="card">
            <div class="row">
                <div>
                    <h2>Demo Arif <small>Deck Cadet</small></h2><span class="badge ">Not started</span><span
                        class="badge ">None</span>
                </div>
                <div class="actions"><button onclick="openCrew('CR-002')">Profile</button><button
                        onclick="editEnrol('ENR-001')">Program details</button><button
                        onclick="attendance('ENR-001')">Attendance</button></div>
            </div>
            <div class="grid three" style="margin-top:15px">
                <div><small>Package paid / balance</small><br><b>BDT 0 / BDT 350,000</b></div>
                <div><small>Attendance (present / scheduled hours)</small><br><b>0 / 0 hours · 0%</b></div>
                <div><small>90-day review date</small><br><b>Arrival not recorded</b></div>
            </div>
            <p class="muted">Visa: Processing · Medical: Pending · Accommodation: Pending · Food: Pending · Interview:
                Pending</p>
        </div>
        <div class="card">
            <div class="row">
                <div>
                    <h2>Demo Nila <small>Engine Cadet</small></h2><span class="badge ">Not started</span><span
                        class="badge ">None</span>
                </div>
                <div class="actions"><button onclick="openCrew('CR-003')">Profile</button><button
                        onclick="editEnrol('ENR-002')">Program details</button><button
                        onclick="attendance('ENR-002')">Attendance</button></div>
            </div>
            <div class="grid three" style="margin-top:15px">
                <div><small>Package paid / balance</small><br><b>BDT 0 / BDT 350,000</b></div>
                <div><small>Attendance (present / scheduled hours)</small><br><b>0 / 0 hours · 0%</b></div>
                <div><small>90-day review date</small><br><b>Arrival not recorded</b></div>
            </div>
            <p class="muted">Visa: Pending · Medical: Pending · Accommodation: Pending · Food: Pending · Interview: Pending
            </p>
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v1.0 • Local browser data only. No real login, cloud sharing,
            banking or file storage.</footer>
    </div>
@endsection
