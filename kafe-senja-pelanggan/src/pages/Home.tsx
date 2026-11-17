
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

import './Home.css';

const Home: React.FC = () => {
  const navigate = useNavigate();
  const [showPassword, setShowPassword] = useState(false);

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
              />

              <div className="password-wrapper">
                <IonInput
                  className="login-input"
                  type={showPassword ? 'text' : 'password'}
                  label="Password"
                  labelPlacement="floating"
                  placeholder="Masukkan password"
                  fill="outline"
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

              <div className="forgot-password">
                <IonText>
                  <span>Lupa password?</span>
                </IonText>
                <p>Hubungi kasir untuk reset password.</p>
              </div>

              <IonButton expand="block" className="login-button">
                Masuk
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
