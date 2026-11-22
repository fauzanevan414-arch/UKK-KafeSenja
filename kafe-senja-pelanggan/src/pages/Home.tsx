
import {
  IonButton,
  IonContent,
  IonIcon,
  IonInput,
  IonPage,
  IonText,
} from '@ionic/react';
import { eyeOffOutline, eyeOutline } from 'ionicons/icons';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

import { apiRequest } from '../services/api';
import './Home.css';

interface LoginResponse {
  message: string;
  token: string;
  user: {
    id: number;
    username: string;
    phone: string;
    role: string;
    wajib_ganti_password: boolean;
  };
}

const Home: React.FC = () => {
  const navigate = useNavigate();

  const [showPassword, setShowPassword] = useState(false);
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [errorMessage, setErrorMessage] = useState('');

  const handleLogin = async (): Promise<void> => {
    setLoading(true);
    setErrorMessage('');

    try {
      const response = (await apiRequest('/pelanggan/login', {
        method: 'POST',
        body: JSON.stringify({
          phone,
          password,
        }),
      })) as LoginResponse;

      localStorage.setItem('token', response.token);
      localStorage.setItem('user', JSON.stringify(response.user));

      if (response.user.wajib_ganti_password) {
      navigate('/ganti-password');
      } else {
      navigate('/menu');
      }
    } catch (error) {
      if (error instanceof Error) {
        setErrorMessage(error.message);
      } else {
        setErrorMessage('Tidak dapat terhubung ke server.');
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <IonPage>
      <IonContent fullscreen className="login-content">
        <div className="login-container">

          <div className="login-brand">
            <div className="brand-logo">KS</div>
            <h1>Kedai Kopi Senja</h1>
            <p>Hangatnya kopi, nyamannya suasana.</p>
          </div>

          <div className="login-card">
            <div className="login-heading">
              <h2>Selamat Datang!</h2>
              <p>Silakan masuk ke akun pelanggan Anda.</p>
            </div>

            <div className="login-form">
              <IonInput
                className="login-input"
                type="tel"
                label="Nomor HP"
                labelPlacement="floating"
                placeholder="Masukkan nomor HP"
                fill="outline"
                value={phone}
                onIonInput={(e) => setPhone(e.detail.value ?? '')}
              />

              <div className="password-wrapper">
                <IonInput
                  className="login-input"
                  type={showPassword ? 'text' : 'password'}
                  label="Password"
                  labelPlacement="floating"
                  placeholder="Masukkan password"
                  fill="outline"
                  value={password}
                  onIonInput={(e) => setPassword(e.detail.value ?? '')}
                />

                <button
                  type="button"
                  className="password-toggle"
                  onClick={() => setShowPassword(!showPassword)}
                  aria-label={showPassword ? 'Sembunyikan password' : 'Lihat password'}
                >
                  <IonIcon
                    icon={showPassword ? eyeOffOutline : eyeOutline}
                  />
                </button>
              </div>

              {errorMessage && (
                <IonText color="danger">
                  <p>{errorMessage}</p>
                </IonText>
              )}

              <div className="forgot-password">
                <IonText>
                  <span>Lupa password?</span>
                </IonText>
                <p>Hubungi kasir untuk reset password.</p>
              </div>

              <IonButton
                expand="block"
                className="login-button"
                onClick={handleLogin}
                disabled={loading || !phone || !password}
              >
                {loading ? 'MEMPROSES...' : 'MASUK'}
              </IonButton>
            </div>

            <div className="register-link">
              <p>
                Belum punya akun?
                <span onClick={() => navigate('/register')}>
                  {' '}Daftar sekarang
                </span>
              </p>
            </div>
          </div>

          <div className="login-footer">
            <p>© 2026 Kedai Kopi Senja</p>
          </div>

        </div>
      </IonContent>
    </IonPage>
  );
};

export default Home;