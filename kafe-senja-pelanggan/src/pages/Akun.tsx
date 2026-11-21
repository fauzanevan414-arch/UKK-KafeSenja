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
import { apiRequest } from '../services/api';
import './Akun.css';

interface Pelanggan {
  id: number;
  username: string;
  phone: string;
  role: string;
  wajib_ganti_password: boolean;
}

const Akun: React.FC = () => {
  const navigate = useNavigate();

  const [user] = useState<Pelanggan | null>(() => {
  const savedUser = localStorage.getItem('user');

  return savedUser ? JSON.parse(savedUser) as Pelanggan : null;
});

  const [username, setUsername] = useState(user?.username ?? '');
  const [phone, setPhone] = useState(user?.phone ?? '');
  const [loadingProfile, setLoadingProfile] = useState(false);
  const [profileMessage, setProfileMessage] = useState('');

  const [loadingLogout, setLoadingLogout] = useState(false);

  const [oldPassword, setOldPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [loadingPassword, setLoadingPassword] = useState(false);
  const [passwordMessage, setPasswordMessage] = useState('');

  const handleLogout = async (): Promise<void> => {
  const token = localStorage.getItem('token');

  setLoadingLogout(true);

  try {
    if (token) {
      await apiRequest('/pelanggan/logout', {
        method: 'POST',
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });
    }
  } catch (error) {
    console.error('Logout API gagal:', error);
  } finally {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    setLoadingLogout(false);
    navigate('/home', { replace: true });
  }
};

  const [showOldPassword, setShowOldPassword] = useState(false);
  const [showNewPassword, setShowNewPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  const handleUpdateProfile = async (): Promise<void> => {
  setLoadingProfile(true);
  setProfileMessage('');

  try {
    const token = localStorage.getItem('token');

    const response = await apiRequest('/pelanggan/profile', {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({ username, phone }),
    });

    localStorage.setItem('user', JSON.stringify(response.user));
    setProfileMessage('Profil berhasil diperbarui.');
  } catch (error) {
    setProfileMessage(
      error instanceof Error ? error.message : 'Gagal memperbarui profil.',
    );
  } finally {
    setLoadingProfile(false);
  }
  
};

const handleUpdatePassword = async (): Promise<void> => {
  setPasswordMessage('');

  if (newPassword !== confirmPassword) {
    setPasswordMessage('Konfirmasi password baru tidak sama.');
    return;
  }

  setLoadingPassword(true);

  try {
    const token = localStorage.getItem('token');

    await apiRequest('/pelanggan/password', {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({
        old_password: oldPassword,
        new_password: newPassword,
        new_password_confirmation: confirmPassword,
      }),
    });

    setOldPassword('');
    setNewPassword('');
    setConfirmPassword('');
    setPasswordMessage('Password berhasil diubah.');
  } catch (error) {
    setPasswordMessage(
      error instanceof Error ? error.message : 'Gagal mengubah password.',
    );
  } finally {
    setLoadingPassword(false);
  }
};

  return (
    <IonPage>
      <IonToolbar className="akun-toolbar">
        <IonTitle>Akun Saya</IonTitle>
      </IonToolbar>

      <IonContent className="akun-content">
        <div className="akun-profile">
          <div className="akun-avatar">👤</div>
          <h2>{username}</h2>
          <p>{phone}</p>
          <span className="akun-role">{user?.role ?? 'pelanggan'}</span>
        </div>

        <div className="akun-section">
          <h3>Informasi Profil</h3>

          <div className="akun-info-field">
  <IonLabel>Nama Lengkap</IonLabel>
  <IonInput
    value={username}
    onIonInput={(e) => setUsername(e.detail.value ?? '')}
  />
</div>

<div className="akun-info-field">
  <IonLabel>Nomor HP</IonLabel>
  <IonInput
    type="tel"
    value={phone}
    onIonInput={(e) => setPhone(e.detail.value ?? '')}
  />
</div>

<IonButton
  expand="block"
  className="akun-button"
  onClick={handleUpdateProfile}
  disabled={loadingProfile}
>
  {loadingProfile ? 'Menyimpan...' : 'Simpan Perubahan'}
</IonButton>

{profileMessage && (
  <IonText>
    <p>{profileMessage}</p>
  </IonText>
)}
        </div>

        <div className="akun-section">
          <h3>Ubah Password</h3>

          <div className="akun-password-wrapper">
            <IonItem className="akun-input">
              <IonLabel position="stacked">Password Lama</IonLabel>
              <IonInput
                type={showOldPassword ? 'text' : 'password'}
                placeholder="Masukkan password lama"
                value={oldPassword} onIonInput={(e) => setOldPassword(e.detail.value ?? '')}/> 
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
                placeholder="Masukkan password baru" value={newPassword} onIonInput={(e) => setNewPassword(e.detail.value ?? '')}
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
                placeholder="Ulangi password baru" value={confirmPassword} onIonInput={(e) => setConfirmPassword(e.detail.value ?? '')}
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

          <IonButton expand="block" className="akun-button"onClick={handleUpdatePassword} disabled={loadingPassword}> 
          {loadingPassword ? 'Menyimpan...' : 'Ubah Password'}
          </IonButton>

{passwordMessage && (
  <IonText>
    <p>{passwordMessage}</p>
  </IonText>
)}
        </div>

        <IonButton
        expand="block"
        fill="outline"
        className="akun-logout"
        onClick={handleLogout}
        disabled={loadingLogout}>
        {loadingLogout ? 'Sedang Keluar...' : 'Keluar'}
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
