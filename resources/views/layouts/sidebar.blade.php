<!-- LEFT SIDEBAR -->
&nbsp;
<div id="sidebar-nav" class="sidebar">
    <div class="sidebar-scroll">
        <nav>
            <ul class="nav">
                @if(auth()->user()->jabatan == 'admin')
                    @if(Route::currentRouteName() == 'index_menu' || Route::currentRouteName() == 'create_menu' || Route::currentRouteName() == 'edit_menu')
                        <li><a href="/menu" class="active"><i class="lnr lnr-book"></i> <span>Menu</span></a></li>
                    @else
                        <li><a href="/menu"><i class="lnr lnr-book"></i> <span>Menu</span></a></li>
                    @endif
                    @if(Route::currentRouteName() == 'index_bahan_baku' || Route::currentRouteName() == 'create_bahan_baku' || Route::currentRouteName() == 'edit_bahan_baku')
                        <li><a href="/bahan-baku" class="active"><i class="lnr lnr-leaf"></i> <span>Bahan Baku</span></a></li>
                    @else
                        <li><a href="/bahan-baku"><i class="lnr lnr-leaf"></i> <span>Bahan Baku</span></a></li>
                    @endif
                    @if(Route::currentRouteName() == 'index_transaksi' || Route::currentRouteName() == 'create_transaksi' || Route::currentRouteName() == 'detail_transaksi' || Route::currentRouteName() == 'bayar_transaksi')
                        <li><a href="/transaksi" class="active"><i class="lnr lnr-cart"></i> <span>Transaksi</span></a></li>
                    @else
                        <li><a href="/transaksi"><i class="lnr lnr-cart"></i> <span>Transaksi</span></a></li>
                    @endif
                    @if(Route::currentRouteName() == 'index_laporan_Monitoring_Bahan_Baku')
                        <li><a href="/laporan-monitoring-bahan-baku" class="active"><i class="lnr lnr-book"></i> <span>Monitoring Bahan Baku</span></a></li>
                    @else
                        <li><a href="/laporan-monitoring-bahan-baku"><i class="lnr lnr-book"></i> <span>Monitoring Bahan Baku</span></a></li>
                    @endif
                    @if(Route::currentRouteName() == 'index_laporan_transaksi')
                        <li><a href="/laporan-transaksi" class="active"><i class="lnr lnr-book"></i> <span>Laporan Transaksi</span></a></li>
                    @else
                        <li><a href="/laporan-transaksi"><i class="lnr lnr-book"></i> <span>Laporan Transaksi</span></a></li>
                    @endif
                    @if(Route::currentRouteName() == 'index_pegawai' || Route::currentRouteName() == 'create_pegawai' || Route::currentRouteName() == 'edit_pegawai' || Route::currentRouteName() == 'change_password_pegawai')
                        <li><a href="/pegawai" class="active"><i class="lnr lnr-user"></i> <span>Pegawai</span></a></li>
                    @else
                        <li><a href="/pegawai"><i class="lnr lnr-user"></i> <span>Pegawai</span></a></li>
                    @endif
                @elseif(auth()->user()->jabatan == 'pelayan')
                    @if(Route::currentRouteName() == 'index_transaksi' || Route::currentRouteName() == 'create_transaksi' || Route::currentRouteName() == 'detail_transaksi' || Route::currentRouteName() == 'bayar_transaksi')
                        <li><a href="/transaksi" class="active"><i class="lnr lnr-cart"></i> <span>Transaksi</span></a></li>
                    @else
                        <li><a href="/transaksi"><i class="lnr lnr-cart"></i> <span>Transaksi</span></a></li>
                    @endif
                @elseif(auth()->user()->jabatan == 'kasir')
                    @if(Route::currentRouteName() == 'index_transaksi' || Route::currentRouteName() == 'create_transaksi' || Route::currentRouteName() == 'detail_transaksi' || Route::currentRouteName() == 'bayar_transaksi')
                        <li><a href="/transaksi" class="active"><i class="lnr lnr-cart"></i> <span>Transaksi</span></a></li>
                    @else
                        <li><a href="/transaksi"><i class="lnr lnr-cart"></i> <span>Transaksi</span></a></li>
                    @endif
                    @if(Route::currentRouteName() == 'index_laporan_transaksi')
                        <li><a href="/laporan-transaksi" class="active"><i class="lnr lnr-book"></i> <span>Laporan Transaksi</span></a></li>
                    @else
                        <li><a href="/laporan-transaksi"><i class="lnr lnr-book"></i> <span>Laporan Transaksi</span></a></li>
                    @endif
                @elseif(auth()->user()->jabatan == 'koki')
                    @if(Route::currentRouteName() == 'index_menu' || Route::currentRouteName() == 'create_menu' || Route::currentRouteName() == 'edit_menu')
                        <li><a href="/menu" class="active"><i class="lnr lnr-book"></i> <span>Menu</span></a></li>
                    @else
                        <li><a href="/menu"><i class="lnr lnr-book"></i> <span>Menu</span></a></li>
                    @endif
                @elseif(auth()->user()->jabatan == 'pantry')
                    @if(Route::currentRouteName() == 'index_bahan_baku' || Route::currentRouteName() == 'create_bahan_baku' || Route::currentRouteName() == 'edit_bahan_baku')
                        <li><a href="/bahan-baku" class="active"><i class="lnr lnr-leaf"></i> <span>Bahan Baku</span></a></li>
                    @else
                        <li><a href="/bahan-baku"><i class="lnr lnr-leaf"></i> <span>Bahan Baku</span></a></li>
                    @endif
                    @if(Route::currentRouteName() == 'index_laporan_Monitoring_Bahan_Baku')
                        <li><a href="/laporan-monitoring-bahan-baku" class="active"><i class="lnr lnr-book"></i> <span>Monitoring Bahan Baku</span></a></li>
                    @else
                        <li><a href="/laporan-monitoring-bahan-baku"><i class="lnr lnr-book"></i> <span>Monitoring Bahan Baku</span></a></li>
                    @endif
                @endif
            </ul>
        </nav>
    </div>
</div>
<!-- END LEFT SIDEBAR -->