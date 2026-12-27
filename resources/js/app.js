import {
    createIcons,
    Headphones,
    LayoutDashboard,
    Link,
    LogIn,
    Mail,
    MapPin,
    Phone,
    Rocket,
    Shield,
    UserPlus,
} from 'lucide';
import * as brandIcons from './brand-icons';

createIcons({
    icons: {
        Headphones,
        LayoutDashboard,
        Link,
        LogIn,
        Mail,
        MapPin,
        Phone,
        Rocket,
        Shield,
        UserPlus,
        ...brandIcons,
    },
});
