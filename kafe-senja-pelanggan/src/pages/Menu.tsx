import {
  IonBadge,
  IonButton,
  IonContent,
  IonIcon,
  IonPage,
} from '@ionic/react';
import {
  cartOutline,
  personCircleOutline,
  searchOutline,
} from 'ionicons/icons';
import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';

import BottomNav from '../components/BottomNav';
import { useCart } from '../context/useCart';
import { apiRequest } from '../services/api';
import './Menu.css';

interface MenuItem {
  id: number;
  kode: string;
  nama: string;
  kategori: string;
  harga_jual: string | number;
}

const Menu: React.FC = () => {

  const navigate = useNavigate();
  const { addToCart, totalItems } = useCart();

  const handleAddToCart = (item: MenuItem) => {
  addToCart({
    id: item.id,
    kode: item.kode,
    nama: item.nama,
    kategori: item.kategori,
    harga_jual: Number(item.harga_jual),
  });
  alert(`${item.nama} berhasil ditambahkan ke keranjang!`);
};
  const [menus, setMenus] = useState<MenuItem[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  const categories = ['Semua', 'Minuman', 'Makanan'];

  const [search, setSearch] = useState('');
  const [activeCategory, setActiveCategory] = useState('Semua');

  useEffect(() => {
    const fetchMenus = async () => {
      try {
        const data = await apiRequest('/pelanggan/menu');
        setMenus(data);
      } catch (err) {
        setError(
          err instanceof Error ? err.message : 'Gagal mengambil menu.',
        );
      } finally {
        setLoading(false);
      }
    };

    fetchMenus();
  }, []);

  const filteredMenus = menus.filter((item) => {
  const sesuaiKategori =
    activeCategory === 'Semua' ||
    item.kategori === activeCategory;

  const sesuaiPencarian = item.nama
    .toLowerCase()
    .includes(search.toLowerCase());

  return sesuaiKategori && sesuaiPencarian;
});

  const getImage = (kategori: string) => {
    return kategori === 'Makanan' ? '🍽️' : '☕';
  };

  return (
    <IonPage>
      <IonContent fullscreen className="menu-content">
        <div className="menu-container">

          <header className="menu-header">
            <div className="menu-brand">
              <div className="menu-logo">KS</div>
              <div>
                <h2>Kedai Kopi Senja</h2>
                <p>Customer App</p>
              </div>
            </div>

            <IonButton fill="clear" className="profile-button">
              <IonIcon icon={personCircleOutline} />
            </IonButton>
          </header>

          <section className="menu-welcome">
            <div>
              <p>Selamat datang,</p>
              <h1>Nikmati Hari Anda!</h1>
              <span>Temukan kopi favoritmu hari ini.</span>
            </div>
          </section>

          <div className="menu-search">
              <IonIcon icon={searchOutline} />
            <input type="text" placeholder="Cari menu favorit..." value={search} onChange={(e) => setSearch(e.target.value)}/>
          </div>

          <section className="menu-section">
            <h3>Kategori Menu</h3>
            <div className="menu-categories">
              {categories.map((category) => (
                <IonBadge
                  key={category}
                  className={
                    activeCategory === category
                      ? 'category-active'
                      : 'category-item'
                  }
                  onClick={() => setActiveCategory(category)}
                >
                  {category}
                </IonBadge>
              ))}
            </div>
          </section>

          <section className="menu-section">
            <div className="menu-section-heading">
              <h3>Daftar Menu</h3>
              <span>{filteredMenus.length} menu</span>
            </div>

            {loading && <p>Memuat menu...</p>}

            {error && (
              <p style={{ color: 'red' }}>{error}</p>
            )}

            {!loading && !error && (
              <div className="menu-grid">
                {filteredMenus.map((item) => (
                  <div className="product-card" key={item.id}>
                    <div className="product-image">
                      {getImage(item.kategori)}
                    </div>

                    <div className="product-info">
                      <span className="product-category">
                        {item.kategori}
                      </span>

                      <h4>{item.nama}</h4>

                      <p>
                        Rp {Number(item.harga_jual).toLocaleString('id-ID')}
                      </p>

                      <IonButton
                      expand="block" className="add-menu-button" onClick={() => handleAddToCart(item)}>
                      + Tambah
                      </IonButton>
                    </div>
                  </div>
                ))}
              </div>
            )}

            {!loading && !error && filteredMenus.length === 0 && (
              <p>Belum ada menu tersedia.</p>
            )}
          </section>

          <div className="menu-cart">
            <div>
              <IonIcon icon={cartOutline} />
              <span>Keranjang Pesanan</span>
            </div>

            <IonButton className="cart-button" onClick={() => navigate('/pesanan')}>
              Lihat Pesanan ({totalItems})
            </IonButton>
          </div>

        </div>

        <BottomNav />
      </IonContent>
    </IonPage>
  );
};

export default Menu;
