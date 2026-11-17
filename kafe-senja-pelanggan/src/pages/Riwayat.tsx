import {
  IonContent,
  IonPage,
  IonIcon,
} from '@ionic/react';
import {
  timeOutline,
  receiptOutline,
  chevronForwardOutline,
} from 'ionicons/icons';

import BottomNav from '../components/BottomNav';
import './Riwayat.css';

const Riwayat: React.FC = () => {
  const orders = [
    {
      id: 'PS-001',
      date: '16 November 2026, 09:30',
      table: 'Meja 03',
      items: 'Kopi Susu Senja (2), Croissant (1)',
      total: 54500,
      payment: 'QRIS',
      status: 'Selesai',
    },
    {
      id: 'PS-002',
      date: '16 November 2026, 10:15',
      table: 'Meja 05',
      items: 'Matcha Latte (1), Americano (1)',
      total: 42500,
      payment: 'Tunai',
      status: 'Diproses',
    },
    {
      id: 'PS-003',
      date: '15 November 2026, 14:20',
      table: 'Meja 02',
      items: 'Chocolate Latte (1)',
      total: 23000,
      payment: 'QRIS',
      status: 'Menunggu',
    },
  ];

  const formatRupiah = (value: number) =>
    `Rp ${value.toLocaleString('id-ID')}`;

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
              <h2>
                {orders.filter((item) => item.status === 'Selesai').length}
              </h2>
            </div>
          </div>

          <section className="riwayat-list">
            <h3>Riwayat Transaksi</h3>

            {orders.map((order) => (
              <div className="riwayat-card" key={order.id}>
                <div className="riwayat-card-header">
                  <div>
                    <span className="order-label">Nomor Pesanan</span>
                    <h4>{order.id}</h4>
                  </div>

                  <span className={`order-status ${order.status.toLowerCase()}`}>
                    {order.status}
                  </span>
                </div>

                <div className="order-date">
                  <IonIcon icon={timeOutline} />
                  <span>{order.date}</span>
                </div>

                <div className="order-description">
                  <p>{order.items}</p>
                  <span>{order.table} · {order.payment}</span>
                </div>

                <div className="riwayat-card-footer">
                  <div>
                    <span>Total Pembayaran</span>
                    <strong>{formatRupiah(order.total)}</strong>
                  </div>

                  <button className="detail-button">
                    Detail
                    <IonIcon icon={chevronForwardOutline} />
                  </button>
                </div>
              </div>
            ))}
          </section>

        </div>
      </IonContent>
       <BottomNav />
    </IonPage>
  );
};

export default Riwayat;
