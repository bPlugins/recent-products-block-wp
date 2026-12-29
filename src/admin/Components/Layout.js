import { Outlet, Link, useLocation } from 'react-router-dom';
import { __ } from '@wordpress/i18n';

import Header from '../../../../bpl-tools/Admin/Header/Base';
import Button from '../../../../bpl-tools/Components/Button/Button';

const navigation = [
	{ name: __('Welcome', 'recent-products-block'), href: '/welcome' },
	{ name: __('Demos', 'recent-products-block'), href: '/demos' },
	{ name: __('Pricing', 'recent-products-block'), href: '/pricing' },
	{ name: __('Feature Comparison', 'recent-products-block'), href: '/feature-comparison' },
	{ name: __('Settings', 'recent-products-block'), href: '/settings' }
];

const Layout = (props) => {
	const location = useLocation();

	return <div className='bPlDashboard'>
		{/* Not bpl-tools Header/Free: its button has a padlock icon, and nothing in this plugin is locked. */}
		<Header {...props} buttons={<Button className='wrpbUpgrade' href='#pricing'>{__('Get Pro', 'recent-products-block')}</Button>}>
			<nav className='bPlDashboardNav'>
				{navigation
					?.map((item, index) => <Link
						key={index}
						to={item.href}
						className={`wrpbNavLink ${location.pathname === item.href ? 'wrpbActive' : ''}`}
					>
						{item.name}
					</Link>)}
			</nav>
		</Header>

		<main className='bPlDashboardMain'>
			<Outlet />
		</main>
	</div>
}
export default Layout;
