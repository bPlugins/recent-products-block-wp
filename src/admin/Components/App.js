import {
  HashRouter as Router,
  Routes,
  Route,
  Navigate,
} from "react-router-dom";

import { __ } from "@wordpress/i18n";

import Demos from "../../../../bpl-tools/Admin/Demos";
// The Base components take the plan data as a prop: the bundled copy (productInfo in utils/data.js) is used,
// so these pages make no request to api.bplugins.com. Update it when the plans or prices change.
import PricingBase from "../../../../bpl-tools/Admin/Pricing/Base";
import FeatureCompareBase from "../../../../bpl-tools/Admin/FeatureCompare/Base";
import Settings from "../../../../bpl-tools/Admin/Settings";

import Layout from "./Layout";
import Welcome from "./Welcome";
import GoogleFontsSetting from "./GoogleFontsSetting";
import { demoInfo, pricingInfo, productInfo, welcomeInfo } from "../utils/data";

// Exactly what uninstall.php deletes.
const cleanupItems = [
  __("ShortCode posts (Recent Products > ShortCodes)", "recent-products-block"),
  __("Plugin settings (Google Fonts and this option)", "recent-products-block"),
];

// The default text of bpl-tools also offers "future updates", which the free plugin gets too.
const ctaBanner = {
  description: __("Upgrade to Pro and get every feature and priority support — backed by a 14 days money-back guarantee.", "recent-products-block"),
};

const App = (props) => {
  const { adminUrl } = props;

  return (
    <Router>
      <Routes>
        <Route path="/" element={<Layout {...props} />}>
          <Route index element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

          <Route path="welcome" element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

          <Route
            path="demos"
            element={<Demos demoInfo={demoInfo} {...props} />}
          />

          <Route
            path="pricing"
            element={
              <PricingBase pricingInfo={pricingInfo} options={{}} {...props} product={productInfo} />
            }
          />

          <Route
            path="feature-comparison"
            element={<FeatureCompareBase plans={["free", "pro"]} ctaBanner={ctaBanner} {...props} product={productInfo} />}
          />

          <Route path="settings" element={<Settings {...props} ajaxAction="wrpbSaveUninstallOption" cleanupItems={cleanupItems}><GoogleFontsSetting {...props} /></Settings>} />

          <Route path="*" element={<Navigate to="/welcome" replace />} />
        </Route>
      </Routes>
    </Router>
  );
};
export default App;
