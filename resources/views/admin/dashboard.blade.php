
@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    <!-- WELCOME -->
    <div class="welcome">
        <div>
            <h2>Welcome to Dashboard 👋</h2>
            <p>Here's what's happening with your website today.</p>
        </div>

        <button class="date-btn" type="button">
            ◷ &nbsp; Overview Dashboard
        </button>
    </div>

    <!-- STATISTICS -->
    <div class="stats">

        <div class="stat-card">
            <div class="stat-top">
                Total Visitors
                <div class="stat-icon">◉</div>
            </div>
            <div class="stat-number">12,580</div>
            <div class="stat-footer">
                ↗ 12.8% <span>vs last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                Total Enquiries
                <div class="stat-icon">✉</div>
            </div>
            <div class="stat-number">248</div>
            <div class="stat-footer">
                ↗ 8.4% <span>vs last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                Total Services
                <div class="stat-icon">⚙</div>
            </div>
            <div class="stat-number">18</div>
            <div class="stat-footer">
                <span>Website service pages</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                Total Products
                <div class="stat-icon">▣</div>
            </div>
            <div class="stat-number">36</div>
            <div class="stat-footer">
                <span>Published products</span>
            </div>
        </div>

    </div>

    <!-- ANALYTICS -->
    <div class="analytics">

        <div class="panel">

            <div class="panel-head">
                <div>
                    <h3>Website Analytics</h3>
                    <p>Visitor activity overview</p>
                </div>

                <select class="period" id="chartPeriod">
                    <option value="week">Last 7 Days</option>
                    <option value="month">Last 30 Days</option>
                </select>
            </div>

            <div class="chart-box">
                <canvas id="visitorChart"></canvas>
            </div>

        </div>

        <!-- QUICK ACTIONS -->
        <div class="panel">

            <div class="panel-head">
                <div>
                    <h3>Quick Actions</h3>
                    <p>Manage your website quickly</p>
                </div>
            </div>

            <div class="quick-grid">

                <a href="#" class="quick-link">
                    <div class="quick-icon">＋</div>
                    <h4>Add New Page</h4>
                    <p>Create website page</p>
                </a>

                <a href="#" class="quick-link">
                    <div class="quick-icon">⚙</div>
                    <h4>Add Service</h4>
                    <p>Manage services</p>
                </a>

                <a href="#" class="quick-link">
                    <div class="quick-icon">▧</div>
                    <h4>Upload Banner</h4>
                    <p>Update homepage</p>
                </a>

                <a href="#" class="quick-link">
                    <div class="quick-icon">✉</div>
                    <h4>View Enquiries</h4>
                    <p>Check new enquiries</p>
                </a>

            </div>

        </div>

    </div>

    <!-- RECENT ENQUIRIES -->
    <div class="panel table-panel">

        <div class="panel-head">
            <div>
                <h3>Recent Enquiries</h3>
                <p>Latest website contact submissions</p>
            </div>

            <a href="#" class="view-all">View All →</a>
        </div>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>CONTACT NAME</th>
                        <th>EMAIL ADDRESS</th>
                        <th>SERVICE</th>
                        <th>DATE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td><strong>Kuldeep Khaware</strong></td>
                        <td>kuldeep@example.com</td>
                        <td>OBHS Application</td>
                        <td>08 Dec 2026</td>
                        <td><span class="status new">New</span></td>
                    </tr>

                    <tr>
                        <td><strong>Amit Verma</strong></td>
                        <td>amit@example.com</td>
                        <td>Railway Solutions</td>
                        <td>07 Dec 2026</td>
                        <td><span class="status">Pending</span></td>
                    </tr>

                    <tr>
                        <td><strong>Priya Singh</strong></td>
                        <td>priya@example.com</td>
                        <td>Software Development</td>
                        <td>06 Dec 2026</td>
                        <td><span class="status completed">Completed</span></td>
                    </tr>

                    <tr>
                        <td><strong>Vikas Kumar</strong></td>
                        <td>vikas@example.com</td>
                        <td>MCC Application</td>
                        <td>05 Dec 2026</td>
                        <td><span class="status new">New</span></td>
                    </tr>
                </tbody>
            </table>

        </div>

    </div>

@endsection
