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
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

import BottomNav from '../components/BottomNav';
import { useCart } from '../context/useCart';
import { apiRequest } from '../services/api';
import './Pesanan.css';

const Pesanan: React.FC = () => {
  const navigate = useNavigate();

  const {
    cart,
    updateQuantity,
    removeFromCart,
    clearCart,
  } = useCart();

  const [selectedTable, setSelectedTable] = useState<number | null>(null);
  const [metodeBayar, setMetodeBayar] = useState('Tunai');
  const [loading, setLoading] = useState(false);
  const [errorMessage, setErrorMessage] = useState('');
  const [successMessage, setSuccessMessage] = useState('');

  const subtotal = cart.reduce(
    (total, item) => total + item.harga_jual * item.quantity,
    0
  );

  const layanan = subtotal * 0.05;
  const pajak = (subtotal + layanan) * 0.10;
  const total = subtotal + layanan + pajak;

  const formatRupiah = (value: number): string =>
    `Rp ${value.toLocaleString('id-ID')}`;

  const handleCheckout = async (): Promise<void> => {
    if (cart.length === 0 || selectedTable === null) {
      return;
    }

    setLoading(true);
    setErrorMessage('');
    setSuccessMessage('');

    try {
      const response = await apiRequest('/pelanggan/pesanan', {
        method: 'POST',
        body: JSON.stringify({
          nomor_meja: selectedTable,
          metode_bayar: metodeBayar,
          items: cart.map((item) => ({
            menu_id: item.id,
            jumlah: item.quantity,
          })),
        }),
      });

      clearCart();

      setSuccessMessage(
        `Pesanan berhasil dibuat. Nomor pesanan: ${response.pesanan.id}`
      );
    } catch (error) {
      setErrorMessage(
        error instanceof Error ? error.message : 'Checkout gagal.'
      );
    } finally {
      setLoading(false);
    }
  };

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

            {cart.length === 0 ? (
              <p>Keranjang masih kosong. Silakan pilih menu terlebih dahulu.</p>
            ) : (
              cart.map((item) => (
                <div className="order-item" key={item.id}>
                  <div className="order-image">
                    {item.kategori === 'Makanan' ? '🍽️' : '☕'}
                  </div>

                  <div className="order-detail">
                    <h4>{item.nama}</h4>
                    <p>{formatRupiah(item.harga_jual)}</p>

                    <div className="quantity-control">
                      <button
                        onClick={() =>
                          updateQuantity(item.id, item.quantity - 1)
                        }
                      >
                        <IonIcon icon={removeOutline} />
                      </button>

                      <span>{item.quantity}</span>

                      <button
                        onClick={() =>
                          updateQuantity(item.id, item.quantity + 1)
                        }
                      >
                        <IonIcon icon={addOutline} />
                      </button>
                    </div>
                  </div>

                  <button
                    className="delete-order"
                    onClick={() => removeFromCart(item.id)}
                  >
                    <IonIcon icon={trashOutline} />
                  </button>
                </div>
              ))
            )}
          </section>

          <section className="table-section">
            <h3>Pilih Nomor Meja</h3>
            <p>Silakan pilih meja yang tersedia.</p>

            <div className="table-grid">
              {Array.from({ length: 10 }, (_, index) => {
                const table = index + 1;

                return (
                  <button
                    key={table}
                    className={
                      selectedTable === table ? 'table-active' : 'table-item'
                    }
                    onClick={() => setSelectedTable(table)}
                  >
                    {table}
                  </button>
                );
              })}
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
              <span>{formatRupiah(layanan)}</span>
            </div>

            <div className="summary-row">
              <span>Pajak (10%)</span>
              <span>{formatRupiah(pajak)}</span>
            </div>

            <div className="summary-row">
              <label htmlFor="metode-bayar">Metode Pembayaran</label>
              <select
                id="metode-bayar"
                value={metodeBayar}
                onChange={(e) => setMetodeBayar(e.target.value)}
              >
                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
              </select>
            </div>

            <div className="summary-total">
              <strong>Total Pembayaran</strong>
              <strong>{formatRupiah(total)}</strong>
            </div>

            {errorMessage && (
              <p style={{ color: 'red' }}>{errorMessage}</p>
            )}

            {successMessage && (
              <p style={{ color: 'green' }}>{successMessage}</p>
            )}

            <IonButton
              expand="block"
              className="checkout-button"
              disabled={
                cart.length === 0 ||
                selectedTable === null ||
                loading
              }
              onClick={handleCheckout}
            >
              {loading ? 'Memproses...' : 'Lanjut Pembayaran'}
            </IonButton>
          </section>

        </div>
      </IonContent>

      <BottomNav />
    </IonPage>
  );
};

export default Pesanan;
