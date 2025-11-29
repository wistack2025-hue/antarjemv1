  <div class="header-section">
                    <div class="floating-elements">
                        <div class="floating-icon" style="top: 20%; left: 80%;"><i class="fas fa-bed"></i></div>
                        <div class="floating-icon" style="top: 60%; left: 10%;"><i class="fas fa-utensils"></i></div>
                        <div class="floating-icon" style="top: 40%; left: 65%;"><i class="fas fa-swimming-pool"></i></div>
                        <div class="floating-icon" style="top: 70%; left: 85%;"><i class="fas fa-wifi"></i></div>
                        <div class="floating-icon" style="top: 30%; left: 15%;"><i class="fas fa-spa"></i></div>
                    </div>
                    <h1 class="hotel-title">Hotel Elite Bali Resort</h1>
                    <p class="welcome-text">Selamat datang di sistem manajemen Hotel Elite. Pantau aktivitas hotel, kelola reservasi, dan lihat laporan terbaru.</p>
                    <div class="address">
                        <i class="fas fa-map-marker-alt"></i> Jl. Raya Kuta No. 123, Bali, Indonesia
                    </div>
                </div>
                
                <!-- Form dengan Select2 -->
                <div class="form-container">
                    <h3 class="form-title">Form Pemesanan Kamar</h3>
                    <form id="reservationForm">
                        <div class="form-row">
                            <div class="form-col-6">
                                <label class="form-label">Nama Tamu</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama tamu">
                            </div>
                            <div class="form-col-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" placeholder="Masukkan email">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col-6">
                                <label class="form-label">Tipe Kamar</label>
                                <select class="form-select room-type-select">
                                    <option value="">Pilih tipe kamar</option>
                                    <option value="standard">Standard Room</option>
                                    <option value="deluxe">Deluxe Room</option>
                                    <option value="suite">Suite Room</option>
                                    <option value="family">Family Room</option>
                                </select>
                            </div>
                            <div class="form-col-6">
                                <label class="form-label">Jumlah Kamar</label>
                                <select class="form-select">
                                    <option value="1">1 Kamar</option>
                                    <option value="2">2 Kamar</option>
                                    <option value="3">3 Kamar</option>
                                    <option value="4">4 Kamar</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col-6">
                                <label class="form-label">Check-in</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="form-col-6">
                                <label class="form-label">Check-out</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col-12">
                                <label class="form-label">Fasilitas Tambahan</label>
                                <select class="facilities-select" multiple="multiple" style="width: 100%">
                                    <option value="breakfast">Sarapan</option>
                                    <option value="spa">Spa Treatment</option>
                                    <option value="airport">Transfer Bandara</option>
                                    <option value="dinner">Makan Malam</option>
                                    <option value="laundry">Laundry Service</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col-12">
                                <label class="form-label">Permintaan Khusus</label>
                                <textarea class="form-control" rows="3" placeholder="Masukkan permintaan khusus"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col-12">
                                <button type="submit" class="btn"><i class="fas fa-save"></i> Simpan Reservasi</button>
                                <button type="reset" class="btn btn-light" style="margin-left: 10px;"><i class="fas fa-times"></i> Reset</button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <h3>Kamar Terisi</h3>
                        <h2>42/80</h2>
                        <p><i class="fas fa-arrow-up" style="color: #2ecc71;"></i> 5% dari bulan lalu</p>
                    </div>
                    <div class="stat-card">
                        <h3>Tingkat Okupansi</h3>
                        <h2>72.5%</h2>
                        <p><i class="fas fa-arrow-up" style="color: #2ecc71;"></i> 8% dari bulan lalu</p>
                    </div>
                    <div class="stat-card">
                        <h3>Pendapatan Hari Ini</h3>
                        <h2>Rp 12.450.000</h2>
                        <p><i class="fas fa-arrow-up" style="color: #2ecc71;"></i> 12% dari kemarin</p>
                    </div>
                    <div class="stat-card">
                        <h3>Check-in Hari Ini</h3>
                        <h2>15</h2>
                        <p><i class="fas fa-arrow-down" style="color: #e74c3c;"></i> 3 dari kemarin</p>
                    </div>
                </div>
                
                <!-- Order Management -->
                <div class="order-management">
                    <div class="section-header">
                        <h2>Manajemen Reservasi</h2>
                        <button class="btn"><i class="fas fa-plus"></i> Reservasi Baru</button>
                    </div>
                    <table id="ordersTable" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID Reservasi</th>
                                <th>Nama Tamu</th>
                                <th>Tipe Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="ID Reservasi">RES001</td>
                                <td data-label="Nama Tamu">Budi Santoso</td>
                                <td data-label="Tipe Kamar">Deluxe Room</td>
                                <td data-label="Check-in">15/09/2023</td>
                                <td data-label="Check-out">18/09/2023</td>
                                <td data-label="Status"><span class="status status-completed">Checked-in</span></td>
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <button class="action-btn btn-view"><i class="fas fa-eye"></i> View</button>
                                        <button class="action-btn btn-edit"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="action-btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
                                        <button class="action-btn btn-cancel"><i class="fas fa-times"></i> Check-out</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="ID Reservasi">RES002</td>
                                <td data-label="Nama Tamu">Sari Indah</td>
                                <td data-label="Tipe Kamar">Suite Room</td>
                                <td data-label="Check-in">16/09/2023</td>
                                <td data-label="Check-out">20/09/2023</td>
                                <td data-label="Status"><span class="status status-processing">Confirmed</span></td>
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <button class="action-btn btn-view"><i class="fas fa-eye"></i> View</button>
                                        <button class="action-btn btn-edit"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="action-btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
                                        <button class="action-btn btn-cancel"><i class="fas fa-times"></i> Cancel</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="ID Reservasi">RES003</td>
                                <td data-label="Nama Tamu">Joko Widodo</td>
                                <td data-label="Tipe Kamar">Family Room</td>
                                <td data-label="Check-in">17/09/2023</td>
                                <td data-label="Check-out">19/09/2023</td>
                                <td data-label="Status"><span class="status status-pending">Pending</span></td>
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <button class="action-btn btn-view"><i class="fas fa-eye"></i> View</button>
                                        <button class="action-btn btn-edit"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="action-btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
                                        <button class="action-btn btn-request"><i class="fas fa-check"></i> Confirm</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="ID Reservasi">RES004</td>
                                <td data-label="Nama Tamu">Dewi Kusuma</td>
                                <td data-label="Tipe Kamar">Standard Room</td>
                                <td data-label="Check-in">18/09/2023</td>
                                <td data-label="Check-out">21/09/2023</td>
                                <td data-label="Status"><span class="status status-cancelled">Cancelled</span></td>
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <button class="action-btn btn-view"><i class="fas fa-eye"></i> View</button>
                                        <button class="action-btn btn-edit"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="action-btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
                                        <button class="action-btn btn-request"><i class="fas fa-redo"></i> Restore</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="ID Reservasi">RES005</td>
                                <td data-label="Nama Tamu">Rudi Hartono</td>
                                <td data-label="Tipe Kamar">Deluxe Room</td>
                                <td data-label="Check-in">19/09/2023</td>
                                <td data-label="Check-out">22/09/2023</td>
                                <td data-label="Status"><span class="status status-processing">Confirmed</span></td>
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <button class="action-btn btn-view"><i class="fas fa-eye"></i> View</button>
                                        <button class="action-btn btn-edit"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="action-btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
                                        <button class="action-btn btn-cancel"><i class="fas fa-times"></i> Cancel</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>