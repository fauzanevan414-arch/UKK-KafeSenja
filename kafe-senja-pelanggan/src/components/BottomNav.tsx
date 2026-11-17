import { IonIcon } from '@ionic/react';
import {
  gridOutline,
  personOutline,
  receiptOutline,
  timeOutline,
} from 'ionicons/icons';
import { useLocation, useNavigate } from 'react-router-dom';

import './BottomNav.css';

const BottomNav: React.FC = () => {
  const navigate = useNavigate();
  const location = useLocation();

  const menus = [
    { label: 'Menu', path: '/menu', icon: gridOutline },
    { label: 'Pesanan', path: '/pesanan', icon: receiptOutline },
    { label: 'Riwayat', path: '/riwayat', icon: timeOutline },
    { label: 'Akun', path: '/akun', icon: personOutline },
  ];

  return (
    <div className="bottom-nav">
      {menus.map((item) => (
        <button
          key={item.path}
          className={`bottom-nav-item ${
            location.pathname === item.path ? 'active' : ''
          }`}
          onClick={() => navigate(item.path)}
        >
          <IonIcon icon={item.icon} />
          <span>{item.label}</span>
        </button>
      ))}
    </div>
  );
};

export default BottomNav;
