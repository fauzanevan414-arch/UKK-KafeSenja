
import { useEffect, useState } from 'react';
import type { ReactNode } from 'react';

import { CartContext } from './cartContextBase';
import type { CartItem } from './cartTypes';

export const CartProvider: React.FC<{ children: ReactNode }> = ({ children }) => {
  const [cart, setCart] = useState<CartItem[]>(() => {
    try {
      return JSON.parse(localStorage.getItem('kafe_cart') || '[]');
    } catch {
      return [];
    }
  });

  useEffect(() => {
    localStorage.setItem('kafe_cart', JSON.stringify(cart));
  }, [cart]);

  const addToCart = (item: Omit<CartItem, 'quantity'>): void => {
    setCart((previous) => {
      const existing = previous.find((menu) => menu.id === item.id);

      if (existing) {
        return previous.map((menu) =>
          menu.id === item.id
            ? { ...menu, quantity: menu.quantity + 1 }
            : menu
        );
      }

      return [...previous, { ...item, quantity: 1 }];
    });
  };

  const removeFromCart = (id: number): void => {
    setCart((previous) => previous.filter((item) => item.id !== id));
  };

  const updateQuantity = (id: number, quantity: number): void => {
    if (quantity <= 0) {
      removeFromCart(id);
      return;
    }

    setCart((previous) =>
      previous.map((item) =>
        item.id === id ? { ...item, quantity } : item
      )
    );
  };

  const clearCart = (): void => setCart([]);

  const totalItems = cart.reduce(
    (total, item) => total + item.quantity,
    0
  );

  return (
    <CartContext.Provider
      value={{
        cart,
        addToCart,
        updateQuantity,
        removeFromCart,
        clearCart,
        totalItems,
      }}
    >
      {children}
    </CartContext.Provider>
  );
};
