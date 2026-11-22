
import {
  IonButton,
  IonContent,
  IonIcon,
  IonInput,
  IonPage,
  IonText,
  IonSpinner,
} from '@ionic/react';
import { eyeOffOutline, eyeOutline } from 'ionicons/icons';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

import { apiRequest } from '../services/api';
import './Register.css';

const Register: React.FC = () => {
  const navigate = useNavigate();

  const [username, setUsername] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');

  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  const handleRegister = async () => {
    setError('');
    setSuccess('');

    if (!username.trim() || !phone || !password || !confirmPassword) {
      setError('Semua kolom wajib diisi.');
      return;
    }

    if (!/^[0-9]{10,20}$/.test(phone)) {
      setError('Nomor HP harus berupa angka minimal 10 digit.');
      return;
    }

    if (password.length < 8) {
      setError('Password minimal 8 karakter.');
      return;
    }

    if (password !== confirmPassword) {
      setError('Konfirmasi password tidak cocok.');
      return;
    }

    try {
      setLoading(true);

      const response = await apiRequest('/pelanggan/register', {
        method: 'POST',
        body: JSON.stringify({
          username: username.trim(),
          phone,
          password,
          password_confirmation: confirmPassword,
        }),
      });

      setSuccess(response.message || 'Registrasi berhasil.');

      setTimeout(() => {
        navigate('/');
      }, 1200);
    } catch (err) {
      setError(
        err instanceof Error
          ? err.message
          : 'Registrasi gagal. Silakan coba lagi.'
      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <IonPage>
      <IonContent fullscreen className="register-content">
        <div className="register-container">

          <div className="register-brand">
            <div className="brand-logo">KS</div>
            <h1>Kedai Kopi Senja</h1>
            <p>Hangatnya kopi, nyamannya suasana.</p>
          </div>

          <div className="register-card">
            <div className="register-heading">
              <h2>Buat Akun</h2>
              <p>Daftar untuk menikmati layanan kami.</p>
            </div>

            <div className="register-form">
              <IonInput
                className="register-input"
                type="text"
                label="Nama Lengkap"
                labelPlacement="floating"
                placeholder="Masukkan nama lengkap"
                fill="outline"
                value={username}
                onIonInput={(e) => setUsername(e.detail.value || '')}
              />

              <IonInput
                className="register-input"
                type="tel"
                label="Nomor HP"
                labelPlacement="floating"
                placeholder="Masukkan nomor HP"
                fill="outline"
                value={phone}
                onIonInput={(e) =>
                  setPhone((e.detail.value || '').replace(/\D/g, ''))
                }
              />

              <div className="register-password-wrapper">
                <IonInput
                  className="register-input"
                  type={showPassword ? 'text' : 'password'}
                  label="Password"
                  labelPlacement="floating"
                  placeholder="Masukkan password"
                  fill="outline"
                  value={password}
                  onIonInput={(e) => setPassword(e.detail.value || '')}
                />

                <button
                  type="button"
                  className="register-password-toggle"
                  onClick={() => setShowPassword(!showPassword)}
                  aria-label="Tampilkan atau sembunyikan password"
                >
                  <IonIcon icon={showPassword ? eyeOffOutline : eyeOutline} />
                </button>
              </div>

              <div className="register-password-wrapper">
                <IonInput
                  className="register-input"
                  type={showConfirmPassword ? 'text' : 'password'}
                  label="Konfirmasi Password"
                  labelPlacement="floating"
                  placeholder="Ulangi password"
                  fill="outline"
                  value={confirmPassword}
                  onIonInput={(e) =>
                    setConfirmPassword(e.detail.value || '')
                  }
                />

                <button
                  type="button"
                  className="register-password-toggle"
                  onClick={() =>
                    setShowConfirmPassword(!showConfirmPassword)
                  }
                  aria-label="Tampilkan atau sembunyikan konfirmasi password"
                >
                  <IonIcon
                    icon={
                      showConfirmPassword ? eyeOffOutline : eyeOutline
                    }
                  />
                </button>
              </div>

              {error && (
                <IonText color="danger">
                  <p>{error}</p>
                </IonText>
              )}

              {success && (
                <IonText color="success">
                  <p>{success}</p>
                </IonText>
              )}

              <IonButton
                expand="block"
                className="register-button"
                onClick={handleRegister}
                disabled={loading}
              >
                {loading ? <IonSpinner name="crescent" /> : 'Daftar Sekarang'}
              </IonButton>
            </div>

            <div className="register-link">
              <p>
                Sudah punya akun?
                <span onClick={() => navigate('/')}> Masuk di sini</span>
              </p>
            </div>
          </div>

          <div className="register-footer">
            <p>© 2026 Kedai Kopi Senja</p>
          </div>

        </div>
      </IonContent>
    </IonPage>
  );
};

export default Register;
