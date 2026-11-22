
import {
  IonButton,
  IonContent,
  IonInput,
  IonPage,
  IonText,
} from '@ionic/react';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

import { apiRequest } from '../services/api';

const GantiPassword: React.FC = () => {
  const navigate = useNavigate();

  const [oldPassword, setOldPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');

  const handleSubmit = async (): Promise<void> => {
    setError('');
    setMessage('');

    if (newPassword.length < 8) {
      setError('Password baru minimal 8 karakter.');
      return;
    }

    if (newPassword !== confirmPassword) {
      setError('Konfirmasi password tidak cocok.');
      return;
    }

    setLoading(true);

    try {
      await apiRequest('/pelanggan/password', {
        method: 'PUT',
        body: JSON.stringify({
          old_password: oldPassword,
          new_password: newPassword,
          new_password_confirmation: confirmPassword,
        }),
      });

      const savedUser = localStorage.getItem('user');

      if (savedUser) {
        const user = JSON.parse(savedUser);
        user.wajib_ganti_password = false;
        localStorage.setItem('user', JSON.stringify(user));
      }

      setMessage('Password berhasil diubah.');

      setTimeout(() => {
        navigate('/menu', { replace: true });
      }, 1000);
    } catch (err) {
      setError(
        err instanceof Error
          ? err.message
          : 'Gagal mengganti password.'
      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <div style={{ maxWidth: '420px', margin: '60px auto', padding: '24px' }}>
          <h2>Ganti Password</h2>
          <p>
            Demi keamanan akun, silakan ganti password sementara
            sebelum melanjutkan.
          </p>

          <div style={{ marginTop: '24px' }}>
            <IonInput
              type="password"
              label="Password Sementara"
              labelPlacement="floating"
              fill="outline"
              value={oldPassword}
              onIonInput={(e) => setOldPassword(e.detail.value ?? '')}
            />
          </div>

          <div style={{ marginTop: '16px' }}>
            <IonInput
              type="password"
              label="Password Baru"
              labelPlacement="floating"
              fill="outline"
              value={newPassword}
              onIonInput={(e) => setNewPassword(e.detail.value ?? '')}
            />
          </div>

          <div style={{ marginTop: '16px' }}>
            <IonInput
              type="password"
              label="Konfirmasi Password Baru"
              labelPlacement="floating"
              fill="outline"
              value={confirmPassword}
              onIonInput={(e) => setConfirmPassword(e.detail.value ?? '')}
            />
          </div>

          {error && (
            <IonText color="danger">
              <p>{error}</p>
            </IonText>
          )}

          {message && (
            <IonText color="success">
              <p>{message}</p>
            </IonText>
          )}

          <IonButton
            expand="block"
            style={{ marginTop: '24px' }}
            onClick={handleSubmit}
            disabled={loading || !oldPassword || !newPassword || !confirmPassword}
          >
            {loading ? 'MEMPROSES...' : 'SIMPAN PASSWORD BARU'}
          </IonButton>
        </div>
      </IonContent>
    </IonPage>
  );
};

export default GantiPassword;