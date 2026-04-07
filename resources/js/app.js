import './bootstrap';

// Import Flowbite
import 'flowbite';

// Import Lucide icons
import { createIcons, icons } from 'lucide';

// Initialize Flowbite components
import { initFlowbite } from 'flowbite';

import html2pdf from 'html2pdf.js';
window.html2pdf = html2pdf;

// Initialize Lucide Icons
document.addEventListener('DOMContentLoaded', () => {
    // Initialize Lucide icons
    createIcons({
        icons,
        nameAttr: 'data-lucide',
        attrs: {
            width: 20,
            height: 20,
            stroke: 'currentColor',
            strokeWidth: 2
        }
    });
    
    // Initialize Flowbite
    initFlowbite();
});

// Theme Switcher with DaisyUI
const themeToggle = document.getElementById('theme-toggle');
const themeToggleMobile = document.getElementById('theme-toggle-mobile');

// Function to set theme
function setTheme(theme) {
    const html = document.documentElement;
    html.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
    
    // Update toggle buttons
    const toggleIcons = document.querySelectorAll('.theme-toggle-icon');
    toggleIcons.forEach(icon => {
        if (theme === 'dark') {
            icon.classList.remove('bi-moon-stars');
            icon.classList.add('bi-sun');
        } else {
            icon.classList.remove('bi-sun');
            icon.classList.add('bi-moon-stars');
        }
    });
}

// Function to toggle theme
function toggleTheme() {
    const currentTheme = localStorage.getItem('theme') || 'light';
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    setTheme(newTheme);
}

// Load saved theme
const savedTheme = localStorage.getItem('theme') || 'light';
setTheme(savedTheme);

// Add event listeners for theme toggles
if (themeToggle) {
    themeToggle.addEventListener('click', toggleTheme);
}
if (themeToggleMobile) {
    themeToggleMobile.addEventListener('click', toggleTheme);
}

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const header = document.getElementById('header');
    const scrollTop = document.getElementById('scroll-top');
    
    if (window.scrollY > 50) {
        if (header) header.classList.add('scrolled');
        if (scrollTop) scrollTop.classList.add('active');
    } else {
        if (header) header.classList.remove('scrolled');
        if (scrollTop) scrollTop.classList.remove('active');
    }
});

// Mobile navigation toggle
const mobileToggle = document.getElementById('mobileToggle');
const navList = document.getElementById('nav-list');

if (mobileToggle && navList) {
    mobileToggle.addEventListener('click', function() {
        navList.classList.toggle('active');
        this.classList.toggle('bi-list');
        this.classList.toggle('bi-x');
    });
}

// Scroll to top functionality
const scrollTop = document.getElementById('scroll-top');
if (scrollTop) {
    scrollTop.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// AOS initialization (if AOS is loaded)
if (typeof AOS !== 'undefined') {
    AOS.init({ 
        duration: 700, 
        once: true, 
        offset: 60,
        easing: 'ease-out-cubic'
    });
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#' || href === '#hero') {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else if (href && href !== '#') {
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    });
});

// Active nav link highlighting on scroll
const sections = document.querySelectorAll('section[id]');
if (sections.length > 0) {
    window.addEventListener('scroll', () => {
        const scrollPos = window.scrollY + 100;
        sections.forEach(section => {
            const top = section.offsetTop;
            const height = section.offsetHeight;
            const id = section.getAttribute('id');
            const navLink = document.querySelector(`nav a[href*="#${id}"]`);
            
            if (navLink) {
                if (scrollPos >= top && scrollPos < top + height) {
                    navLink.style.color = 'var(--color-primary)';
                    navLink.style.fontWeight = '600';
                } else {
                    navLink.style.color = '';
                    navLink.style.fontWeight = '';
                }
            }
        });
    });
}

// Preloader
window.addEventListener('load', function() {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.style.display = 'none';
        }, 400);
    }
});

// Form validation enhancement
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memproses...';
            
            // Re-enable button if form submission fails (after 3 seconds)
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }, 3000);
        }
    });
});

// Alert auto-dismiss
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.classList.add('fade');
        setTimeout(() => {
            alert.remove();
        }, 500);
    }, 5000);
});

// Initialize tooltips
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
if (tooltipTriggerList.length > 0 && typeof bootstrap !== 'undefined') {
    tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
}

// Console log for development
if (process.env.NODE_ENV === 'development') {
    console.log('🚀 SiAMang - Sistem Informasi Anak Magang');
    console.log('📦 Libraries loaded: Flowbite, DaisyUI, Lucide');
    console.log('🎨 Theme:', savedTheme);
}