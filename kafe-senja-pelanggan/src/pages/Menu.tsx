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

import BottomNav from '../components/BottomNav';
import './Menu.css';

const Menu: React.FC = () => {
  const categories = ['Semua', 'Kopi', 'Non-Kopi', 'Makanan'];

  const menus = [
    { id: 1, name: 'Kopi Susu Senja', category: 'Kopi', price: 18000, image: '☕' },
    { id: 2, name: 'Americano', category: 'Kopi', price: 15000, image: '🥤' },
    { id: 3, name: 'Matcha Latte', category: 'Non-Kopi', price: 22000, image: '🍵' },
    { id: 4, name: 'Chocolate Latte', category: 'Non-Kopi', price: 20000, image: '🍫' },
    { id: 5, name: 'Croissant', category: 'Makanan', price: 16000, image: '🥐' },
    { id: 6, name: 'French Fries', category: 'Makanan', price: 18000, image: '🍟' },
  ];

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
            <span>Cari menu favorit...</span>
          </div>

          <section className="menu-section">
            <h3>Kategori Menu</h3>
            <div className="menu-categories">
              {categories.map((category, index) => (
                <IonBadge
                  key={category}
                  className={index === 0 ? 'category-active' : 'category-item'}
                >
                  {category}
                </IonBadge>
              ))}
            </div>
          </section>

          <section className="menu-section">
            <div className="menu-section-heading">
              <h3>Menu Favorit</h3>
              <span>Lihat semua</span>
            </div>

            <div className="menu-grid">
              {menus.map((item) => (
                <div className="product-card" key={item.id}>
                  <div className="product-image">
                    {item.image}
                  </div>

                  <div className="product-info">
                    <span className="product-category">{item.category}</span>
                    <h4>{item.name}</h4>
                    <p>Rp {item.price.toLocaleString('id-ID')}</p>

                    <IonButton
                      expand="block"
                      className="add-menu-button"
                    >
                      + Tambah
                    </IonButton>
                  </div>
                </div>
              ))}
            </div>
          </section>

          <div className="menu-cart">
            <div>
              <IonIcon icon={cartOutline} />
              <span>Keranjang Pesanan</span>
            </div>
            <IonButton className="cart-button">
              Lihat Pesanan
            </IonButton>
          </div>

        </div>
        <BottomNav />
      </IonContent>
    </IonPage>
  );
};

export default Menu;
