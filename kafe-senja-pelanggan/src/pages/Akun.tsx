
import {
  IonButton,
  IonContent,
  IonIcon,
  IonInput,
  IonItem,
  IonLabel,
  IonPage,
  IonText,
  IonTitle,
  IonToolbar,
} from '@ionic/react';
import { eyeOffOutline, eyeOutline } from 'ionicons/icons';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

import BottomNav from '../components/BottomNav';
import './Akun.css';

const Akun: React.FC = () => {
  const navigate = useNavigate();

  const [showOldPassword, setShowOldPassword] = useState(false);
  const [showNewPassword, setShowNewPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  return (
    <IonPage>
      <IonToolbar className="akun-toolbar">
        <IonTitle>Akun Saya</IonTitle>
      </IonToolbar>

      <IonContent className="akun-content">
        <div className="akun-profile">
          <div className="akun-avatar">👤</div>
          <h2>Nama Pelanggan</h2>
          <p>081234567890</p>
          <span className="akun-role">Pelanggan</span>
        </div>

        <div className="akun-section">
          <h3>Informasi Profil</h3>

          <IonItem className="akun-input">
            <IonLabel position="stacked">Nama Lengkap</IonLabel>
            <IonInput value="Nama Pelanggan" />
          </IonItem>

          <IonItem className="akun-input">
            <IonLabel position="stacked">Nomor HP</IonLabel>
            <IonInput type="tel" value="081234567890" />
          </IonItem>

          <IonButton expand="block" className="akun-button">
            Simpan Perubahan
          </IonButton>
        </div>

        <div className="akun-section">
          <h3>Ubah Password</h3>

          <div className="akun-password-wrapper">
            <IonItem className="akun-input">
              <IonLabel position="stacked">Password Lama</IonLabel>
              <IonInput
                type={showOldPassword ? 'text' : 'password'}
                placeholder="Masukkan password lama"
              />
            </IonItem>
            <button
              type="button"
              className="akun-password-toggle"
              onClick={() => setShowOldPassword(!showOldPassword)}
            >
              <IonIcon icon={showOldPassword ? eyeOffOutline : eyeOutline} />
            </button>
          </div>

          <div className="akun-password-wrapper">
            <IonItem className="akun-input">
              <IonLabel position="stacked">Password Baru</IonLabel>
              <IonInput
                type={showNewPassword ? 'text' : 'password'}
                placeholder="Masukkan password baru"
              />
            </IonItem>
            <button
              type="button"
              className="akun-password-toggle"
              onClick={() => setShowNewPassword(!showNewPassword)}
            >
              <IonIcon icon={showNewPassword ? eyeOffOutline : eyeOutline} />
            </button>
          </div>

          <div className="akun-password-wrapper">
            <IonItem className="akun-input">
              <IonLabel position="stacked">Konfirmasi Password</IonLabel>
              <IonInput
                type={showConfirmPassword ? 'text' : 'password'}
                placeholder="Ulangi password baru"
              />
            </IonItem>
            <button
              type="button"
              className="akun-password-toggle"
              onClick={() => setShowConfirmPassword(!showConfirmPassword)}
            >
              <IonIcon icon={showConfirmPassword ? eyeOffOutline : eyeOutline} />
            </button>
          </div>

          <IonButton expand="block" className="akun-button">
            Ubah Password
          </IonButton>
        </div>

        <IonButton
          expand="block"
          fill="outline"
          className="akun-logout"
          onClick={() => navigate('/')}
        >
          Keluar
        </IonButton>

        <IonText className="akun-footer">
          <p>Kedai Kopi Senja © 2026</p>
        </IonText>
      </IonContent>

      <BottomNav />
    </IonPage>
  );
};

export default Akun;
