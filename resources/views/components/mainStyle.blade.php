<style>
        /* --- CSS VARIABLES & THEME SETUP --- */
        :root {
            /* Light Theme (Default) */
            --primary-color: #4CAF50;
            --primary-hover: #45a049;
            --bg-body: #F7F7F7;
            --bg-card: #FFFFFF;
            --bg-nav: #FFFFFF;
            --text-main: #333333;
            --text-secondary: #666666;
            --border-color: #E5E5E5;
            --shadow-color: rgba(0, 0, 0, 0.05);
            --feature-icon-bg: #F1F8F4;
            --template-preview-bg: #F5F5F5;
        }

        [data-theme="dark"] {
            /* Dark Theme */
            --primary-color: #4CAF50;
            --primary-hover: #66BB6A;
            --bg-body: #121212;
            --bg-card: #1E1E1E;
            --bg-nav: #1E1E1E;
            --text-main: #E0E0E0;
            --text-secondary: #A0A0A0;
            --border-color: #333333;
            --shadow-color: rgba(0, 0, 0, 0.3);
            --feature-icon-bg: #2C3E30;
            --template-preview-bg: #2A2A2A;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main { flex: 1; }

        /* --- NAVIGATION --- */
        nav {
            background: var(--bg-nav);
            padding: 20px 0;
            box-shadow: 0 1px 3px var(--shadow-color);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-color);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 20px;
            font-weight: 600;
            color: var(--text-main);
            text-decoration: none;
        }

        .logo-icon { width: 32px; height: 32px; }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s;
        }

        nav a:hover { color: var(--primary-color); }
        nav a.active { color: var(--primary-color); font-weight: 600; }

        .btn-register {
            background: var(--primary-color);
            color: white !important;
            padding: 10px 24px;
            border-radius: 4px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.3s;
            font-size: 15px;
        }

        .btn-register:hover { background: var(--primary-hover); }

        /* Theme Toggle Button */
        .theme-toggle-btn {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-left: 10px;
        }
        .theme-toggle-btn:hover { background-color: var(--bg-body); }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
        }

        .mobile-menu-toggle span {
            width: 25px;
            height: 3px;
            background: var(--text-main);
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* --- GLOBAL BTN --- */
        .btn-primary {
            background: var(--primary-color);
            color: white;
            padding: 12px 32px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover { background: var(--primary-hover); }

        .btn-outline {
            display: inline-block; padding: 14px 32px;
            border: 2px solid var(--primary-color); border-radius: 8px;
            color: var(--primary-color); font-weight: 600; text-decoration: none; transition: all 0.3s ease;
        }
        .btn-outline:hover { background: var(--primary-color); color: white; }

        .btn-white {
            background: white; color: var(--primary-color); padding: 14px 36px;
            border: none; border-radius: 4px; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block;
        }
        .btn-white:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }

        /* --- FOOTER --- */
        footer {
            background: #2C2C2C; 
            color: white; padding: 60px 0 30px; margin-top: auto;
        }
        [data-theme="dark"] footer { background: #151515; }

        .footer-container { max-width: 1200px; margin: 0 auto; padding: 0 40px; }
        .footer-content { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 50px; margin-bottom: 40px; }
        
        .footer-logo { font-size: 22px; font-weight: 600; margin-bottom: 16px; color: white; }
        .footer-desc { font-size: 14px; line-height: 1.7; color: #B0B0B0; margin-bottom: 20px; }
        .footer-column h4 { font-size: 16px; font-weight: 600; margin-bottom: 20px; color: white; }
        .footer-column ul { list-style: none; }
        .footer-column ul li { margin-bottom: 12px; }
        .footer-column a { color: #B0B0B0; text-decoration: none; font-size: 14px; transition: color 0.3s; }
        .footer-column a:hover { color: var(--primary-color); }
        .footer-bottom { padding-top: 30px; border-top: 1px solid #444; text-align: center; color: #888; font-size: 14px; }

        /* --- BACK TO TOP BUTTON --- */
        #backToTop {
            position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px;
            background-color: var(--primary-color); color: white; border: none; border-radius: 50%;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            font-size: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); opacity: 0; visibility: hidden;
            transition: all 0.3s ease; z-index: 1001;
        }
        #backToTop.show { opacity: 1; visibility: visible; transform: translateY(0); }
        #backToTop:hover { background-color: var(--primary-hover); transform: translateY(-5px); }

        /* --- RESPONSIVE MEDIA QUERIES (Global) --- */
        @media (max-width: 968px) {
            .nav-container { padding: 0 20px; }
            
            nav ul {
                display: none; position: absolute; top: 80px; left: 0; right: 0;
                background: var(--bg-nav); flex-direction: column; padding: 20px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); gap: 20px;
                border-bottom: 1px solid var(--border-color);
            }
            
            nav ul.active { display: flex; }
            .mobile-menu-toggle { display: flex; }
            .footer-content { grid-template-columns: 1fr; gap: 30px; }
            .footer-container { padding: 0 20px; }
        }
    </style>