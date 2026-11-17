
import {
  IonButton,
  IonContent,
  IonIcon,
  IonInput,
  IonPage,
} from '@ionic/react';
import { eyeOffOutline, eyeOutline } from 'ionicons/icons';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

import './Register.css';

const Register: React.FC = () => {
  const navigate = useNavigate();
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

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
              />

              <IonInput
                className="register-input"
                type="tel"
                label="Nomor HP"
                labelPlacement="floating"
                placeholder="Masukkan nomor HP"
                fill="outline"
              />

              <div className="register-password-wrapper">
                <IonInput
                  className="register-input"
                  type={showPassword ? 'text' : 'password'}
                  label="Password"
                  labelPlacement="floating"
                  placeholder="Masukkan password"
                  fill="outline"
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
                />

                <button
                  type="button"
                  className="register-password-toggle"
                  onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                  aria-label="Tampilkan atau sembunyikan konfirmasi password"
                >
                  <IonIcon icon={showConfirmPassword ? eyeOffOutline : eyeOutline} />
                </button>
              </div>

              <IonButton expand="block" className="register-button">
                Daftar Sekarang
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
