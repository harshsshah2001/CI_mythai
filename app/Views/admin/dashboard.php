<div class="app-content">
    <div class="content-wrapper">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="page-description">
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-xl-4">
                    <div class="card widget widget-stats">
                        <div class="card-body">
                            <div class="widget-stats-container d-flex">
                                <div class="widget-stats-icon widget-stats-icon-primary">
                                    <i class="fa fa-user-plus"></i>
                                </div>
                                <div class="widget-stats-content flex-fill">
                                    <span class="widget-stats-title">Total Agents</span>
                                    <span class="widget-stats-amount"><?= esc($total_agents) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card widget widget-stats">
                        <div class="card-body">
                            <div class="widget-stats-container d-flex">
                                <div class="widget-stats-icon widget-stats-icon-warning">
                                    <i class="fa fa-map-marker-alt"></i>
                                </div>
                                <div class="widget-stats-content flex-fill">
                                    <span class="widget-stats-title">Total Destinations</span>
                                    <span class="widget-stats-amount"><?= esc($total_destinations) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card widget widget-stats">
                        <div class="card-body">
                            <div class="widget-stats-container d-flex">
                                <div class="widget-stats-icon widget-stats-icon-danger">
                                    <i class="fa fa-bullseye"></i>
                                </div>
                                <div class="widget-stats-content flex-fill">
                                    <span class="widget-stats-title">Total Activities</span>
                                    <span class="widget-stats-amount"><?= esc($total_activities) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-xl-4">
                    <div class="card widget widget-stats">
                        <div class="card-body">
                            <div class="widget-stats-container d-flex">
                                <div class="widget-stats-icon widget-stats-icon-danger">
                                    <i class="fa fa-suitcase-rolling"></i>
                                </div>
                                <div class="widget-stats-content flex-fill">
                                    <span class="widget-stats-title">Total Tours</span>
                                    <span class="widget-stats-amount"><?= esc($total_tours) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card widget widget-stats">
                        <div class="card-body">
                            <div class="widget-stats-container d-flex">
                                <div class="widget-stats-icon widget-stats-icon-primary">
                                    <i class="fa fa-suitcase-rolling"></i>
                                </div>
                                <div class="widget-stats-content flex-fill">
                                    <span class="widget-stats-title">Total Packages</span>
                                    <span class="widget-stats-amount"><?= esc($total_packages) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card widget widget-stats">
                        <div class="card-body">
                            <div class="widget-stats-container d-flex">
                                <div class="widget-stats-icon widget-stats-icon-success">
                                    <i class="fa fa-calendar-check"></i>
                                </div>
                                <div class="widget-stats-content flex-fill">
                                    <span class="widget-stats-title">Total Bookings</span>
                                    <span class="widget-stats-amount"><?= esc($total_bookings) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card widget widget-list">
                        <div class="card-header">
                            <h5 class="card-title">10 Latest Bookings</h5>
                        </div>
                        <div class="card-body">
                           <?php if (!empty($latest_bookings)): ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($latest_bookings as $booking): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong><?= esc($booking->guest_name) ?></strong><br>
                                                <small><?= date('d M Y', strtotime($booking->booking_date)) ?> | <?= esc($booking->tour_name) ?></small>
                                            </div>
                                            <span class="badge <?= $booking->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                <?= ucfirst($booking->payment_status) ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted">No recent bookings found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>


        </div>
    </div>
</div>

