import {
  IonContent,
  IonPage,
  IonIcon,
  IonSpinner,
  IonModal,
  IonButton,
  useIonViewWillEnter,
} from '@ionic/react';
import { timeOutline, receiptOutline } from 'ionicons/icons';
import { useState } from 'react';

import BottomNav from '../components/BottomNav';
import { apiRequest } from '../services/api';
import './Riwayat.css';

const Riwayat: React.FC = () => {
  const [orders, setOrders] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [selectedOrder, setSelectedOrder] = useState<any>(null);

  useIonViewWillEnter(() => {
  const fetchRiwayat = async () => {
    setLoading(true);
    setError('');

    try {
      const response = await apiRequest('/pelanggan/pesanan');
      setOrders(response.pesanan || []);
    } catch (err) {
      setError(
        err instanceof Error
          ? err.message
          : 'Gagal mengambil riwayat pesanan.'
      );
    } finally {
      setLoading(false);
    }
  };

  fetchRiwayat();
});

  const formatRupiah = (value: number) =>
    `Rp ${Number(value).toLocaleString('id-ID')}`;

  const formatTanggal = (tanggal: string) =>
    new Date(tanggal).toLocaleString('id-ID', {
      day: '2-digit',
      month: 'long',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    });

  const totalSelesai = orders.filter(
    (item) => item.status === 'Selesai'
  ).length;

  return (
    <IonPage>
      <IonContent fullscreen className="riwayat-content">
        <div className="riwayat-container">

          <header className="riwayat-header">
            <div>
              <p>Aktivitas Anda</p>
              <h1>Pesanan Saya</h1>
            </div>
            <IonIcon icon={receiptOutline} />
          </header>

          <div className="riwayat-summary">
            <div>
              <span>Total Pesanan</span>
              <h2>{orders.length}</h2>
            </div>
            <div>
              <span>Pesanan Selesai</span>
              <h2>{totalSelesai}</h2>
            </div>
          </div>

          <section className="riwayat-list">
            <h3>Riwayat Transaksi</h3>

            {loading && (
              <div style={{ textAlign: 'center', padding: 30 }}>
                <IonSpinner />
                <p>Memuat riwayat pesanan...</p>
              </div>
            )}

            {!loading && error && (
              <p style={{ textAlign: 'center', color: 'red' }}>
                {error}
              </p>
            )}

            {!loading && !error && orders.length === 0 && (
              <p style={{ textAlign: 'center', padding: 20 }}>
                Belum ada riwayat pesanan.
              </p>
            )}

            {!loading && !error && orders.map((order) => (
              <div className="riwayat-card" key={order.id}>
                <div className="riwayat-card-header">
                  <div>
                    <span className="order-label">Nomor Pesanan</span>
                    <h4>PS-{String(order.id).padStart(4, '0')}</h4>
                  </div>

                  <span className={`order-status ${String(order.status).toLowerCase()}`}>
                    {order.status}
                  </span>
                </div>

                <div className="order-date">
                  <IonIcon icon={timeOutline} />
                  <span>{formatTanggal(order.dibuat_pada)}</span>
                </div>

                <div className="order-description">
                  {order.detail_pesanans?.map((detail: any) => (
                    <p key={detail.id}>
                      {detail.menu?.nama || 'Menu'} ({detail.jumlah_porsi})
                    </p>
                  ))}
                  <span>
                    Meja {order.nomor_meja} · {order.metode_bayar}
                  </span>
                </div>

        <div className="riwayat-card-footer">
          <div>
            <span>Total Pembayaran</span>
            <strong>{formatRupiah(order.total)}</strong>
            </div>
              <button className="detail-button" onClick={() => setSelectedOrder(order)}>Detail</button>
          </div>
        </div>
            ))}
          </section>
          <IonModal
  isOpen={selectedOrder !== null}
  onDidDismiss={() => setSelectedOrder(null)}
>
  <IonContent className="ion-padding">
    {selectedOrder && (
      <div className="struk-container">
        <h2>Detail Pesanan</h2>
        <p>Kedai Kopi Senja</p>

        <hr />

        <p>
          <strong>Nomor Pesanan:</strong>{' '}
          PS-{String(selectedOrder.id).padStart(4, '0')}
        </p>

        <p>
          <strong>Tanggal:</strong>{' '}
          {formatTanggal(selectedOrder.dibuat_pada)}
        </p>

        <p>
          <strong>Meja:</strong> {selectedOrder.nomor_meja}
        </p>

        <p>
          <strong>Pembayaran:</strong> {selectedOrder.metode_bayar}
        </p>

        <p>
          <strong>Status:</strong> {selectedOrder.status}
        </p>

        <hr />

        <h3>Daftar Menu</h3>

        {selectedOrder.detail_pesanans?.map((detail: any) => (
          <div key={detail.id}>
            <p>
              {detail.menu?.nama || 'Menu'} x {detail.jumlah_porsi}
            </p>
            <p>
              {formatRupiah(
                Number(detail.harga_jual_saat_pesan) *
                Number(detail.jumlah_porsi)
              )}
            </p>
          </div>
        ))}

        <hr />

        <p>Subtotal: {formatRupiah(selectedOrder.subtotal)}</p>
        <p>Biaya layanan 5%: {formatRupiah(selectedOrder.service_charge)}</p>
        <p>Pajak 10%: {formatRupiah(selectedOrder.pajak)}</p>

        <h2>
          Total: {formatRupiah(selectedOrder.total)}
        </h2>

        <IonButton
          expand="block"
          onClick={() => setSelectedOrder(null)}
        >
          Tutup
        </IonButton>
      </div>
    )}
  </IonContent>
</IonModal>
        </div>
      </IonContent>

      <BottomNav />
    </IonPage>
  );
};

export default Riwayat;
