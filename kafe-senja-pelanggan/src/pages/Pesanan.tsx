import {
  IonContent,
  IonPage,
  IonButton,
  IonIcon,
} from '@ionic/react';
import {
  arrowBackOutline,
  addOutline,
  removeOutline,
  trashOutline,
} from 'ionicons/icons';
import { useNavigate } from 'react-router-dom';

import BottomNav from '../components/BottomNav';
import './Pesanan.css';


const Pesanan: React.FC = () => {
  const navigate = useNavigate();

  const orders = [
    { id: 1, name: 'Kopi Susu Senja', price: 18000, quantity: 2, image: '☕' },
    { id: 2, name: 'Matcha Latte', price: 22000, quantity: 1, image: '🍵' },
    { id: 3, name: 'Croissant', price: 16000, quantity: 1, image: '🥐' },
  ];

  const subtotal = orders.reduce(
    (total, item) => total + item.price * item.quantity,
    0
  );

  const formatRupiah = (value: number) =>
    `Rp ${value.toLocaleString('id-ID')}`;

  return (
    <IonPage>
      <IonContent fullscreen className="pesanan-content">
        <div className="pesanan-container">

          <header className="pesanan-header">
            <button
              className="back-button"
              onClick={() => navigate('/menu')}
            >
              <IonIcon icon={arrowBackOutline} />
            </button>
            <h2>Keranjang Pesanan</h2>
          </header>

          <section className="pesanan-intro">
            <h1>Pesanan Anda</h1>
            <p>Periksa kembali menu yang ingin Anda pesan.</p>
          </section>

          <section className="order-list">
            <h3>Daftar Menu</h3>

            {orders.map((item) => (
              <div className="order-item" key={item.id}>
                <div className="order-image">{item.image}</div>

                <div className="order-detail">
                  <h4>{item.name}</h4>
                  <p>{formatRupiah(item.price)}</p>

                  <div className="quantity-control">
                    <button><IonIcon icon={removeOutline} /></button>
                    <span>{item.quantity}</span>
                    <button><IonIcon icon={addOutline} /></button>
                  </div>
                </div>

                <button className="delete-order">
                  <IonIcon icon={trashOutline} />
                </button>
              </div>
            ))}
          </section>

          <section className="table-section">
            <h3>Pilih Nomor Meja</h3>
            <p>Silakan pilih meja yang tersedia.</p>

            <div className="table-grid">
              {Array.from({ length: 10 }, (_, index) => (
                <button
                  key={index + 1}
                  className={index === 0 ? 'table-active' : 'table-item'}
                >
                  {index + 1}
                </button>
              ))}
            </div>
          </section>

          <section className="payment-summary">
            <h3>Ringkasan Pembayaran</h3>

            <div className="summary-row">
              <span>Subtotal</span>
              <span>{formatRupiah(subtotal)}</span>
            </div>

            <div className="summary-row">
              <span>Biaya Layanan (5%)</span>
              <span>{formatRupiah(subtotal * 0.05)}</span>
            </div>

            <div className="summary-row">
              <span>Pajak (10%)</span>
              <span>{formatRupiah(subtotal * 0.1)}</span>
            </div>

            <div className="summary-total">
              <strong>Total Pembayaran</strong>
              <strong>{formatRupiah(subtotal * 1.15)}</strong>
            </div>

            <IonButton
              expand="block"
              className="checkout-button"
            >
              Lanjut Pembayaran
            </IonButton>
          </section>

        </div>
      </IonContent>
       <BottomNav />
    </IonPage>
  );
};

export default Pesanan;
