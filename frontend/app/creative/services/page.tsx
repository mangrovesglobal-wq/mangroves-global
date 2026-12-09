import type { Metadata } from "next";
import CreativeServicesContent from "@/components/CreativeServicesContent";
import { getSeoMetadata } from "@/lib/getSeoMetadata";

type CmsService = {
  name: string;
  slug: string;
  icon: string | null;
  short_description: string | null;
  sort_order: number;
};

const API_BASE_URL = process.env.NEXT_PUBLIC_API_BASE_URL || "https://api.mangrovesglobal.com";

async function getCreativeServices(): Promise<CmsService[]> {
  try {
    const res = await fetch(`${API_BASE_URL}/api/services?division=creative`, {
      next: { revalidate: 60 },
    });
    if (!res.ok) return [];
    const json = await res.json();
    return json.data || [];
  } catch {
    return [];
  }
}

export async function generateMetadata(): Promise<Metadata> {
  return getSeoMetadata("creative-services", {
    title: "Creative Services | Advertising, Digital Marketing, Branding & Web — UAE",
    description:
      "Five integrated creative service verticals: advertising campaigns, digital marketing, branding & identity, content production, and web development for UAE businesses.",
    alternates: { canonical: "/creative/services" },
    openGraph: {
      title: "Creative Services | Mangroves Global",
      description:
        "Advertising, digital marketing, branding, content production and web development — integrated creative services built around measurable business outcomes.",
      url: "/creative/services",
    },
  });
}

const jsonLd = {
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BreadcrumbList",
      itemListElement: [
        { "@type": "ListItem", position: 1, name: "Home", item: "https://mangrovesglobal.com/" },
        { "@type": "ListItem", position: 2, name: "Creative", item: "https://mangrovesglobal.com/creative" },
        { "@type": "ListItem", position: 3, name: "Services", item: "https://mangrovesglobal.com/creative/services" },
      ],
    },
    {
      "@type": "WebPage",
      name: "Creative Services",
      url: "https://mangrovesglobal.com/creative/services",
      description: "Advertising, digital marketing, branding, content production and web development for UAE businesses.",
      provider: { "@type": "Organization", name: "Mangroves Global Trading FZ LLC" },
    },
  ],
};

export default async function CreativeServicesPage() {
  const cmsServices = await getCreativeServices();

  return (
    <>
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }} />
      <CreativeServicesContent cmsServices={cmsServices.length > 0 ? cmsServices : undefined} />
    </>
  );
}
